<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use ZipArchive;

/**
 * php spark deploy:package
 *
 * Builds dist/alumni-tracking-system-<date>.zip ready to upload to shared hosting:
 * the committed code (git archive — so no .env, no logs, no uploads), production-only Composer
 * packages, empty writable/ folders, and env.production.example. Commit your changes first.
 */
class DeployPackage extends BaseCommand
{
    protected $group       = 'Alumni';
    protected $name        = 'deploy:package';
    protected $description = 'Build an upload-ready zip for shared hosting.';

    public function run(array $params): void
    {
        $root  = rtrim(ROOTPATH, '\\/');
        $stamp = date('Ymd-His');
        $work  = $root . '/dist/tmp-' . $stamp;
        $zip   = $root . '/dist/alumni-tracking-system-' . $stamp . '.zip';
        @mkdir($root . '/dist', 0775, true);

        exec('git -C ' . escapeshellarg($root) . ' status --porcelain', $dirty);
        if ($dirty) {
            CLI::write('Note: you have uncommitted changes — only committed code is packaged.', 'yellow');
        }

        CLI::write('1/4 Exporting committed code…');
        @mkdir($work, 0775, true);
        $tar = $work . '.tar';
        exec('git -C ' . escapeshellarg($root) . ' archive --format=tar -o ' . escapeshellarg($tar) . ' HEAD', $o, $code);
        if ($code !== 0) {
            CLI::error('git archive failed. Is this a git repository with at least one commit?');

            return;
        }
        (new \PharData($tar))->extractTo($work, null, true);
        @unlink($tar);

        CLI::write('2/4 Installing production Composer packages…');
        exec('composer install --no-dev --optimize-autoloader --no-interaction --no-progress -d ' . escapeshellarg($work) . ' 2>&1', $out, $code);
        if ($code !== 0) {
            CLI::error("composer install failed:\n" . implode("\n", array_slice($out, -10)));

            return;
        }

        CLI::write('3/4 Removing development-only files…');
        foreach (['tests', 'node_modules', 'resources', 'builds', 'dist', 'package.json', 'package-lock.json', 'phpunit.dist.xml', '.gitignore'] as $p) {
            $this->remove($work . '/' . $p);
        }

        CLI::write('4/4 Zipping…');
        $z = new ZipArchive();
        $z->open($zip, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($work, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::SELF_FIRST);
        foreach ($files as $f) {
            $rel = 'alumni-tracking-system/' . str_replace('\\', '/', substr($f->getPathname(), strlen($work) + 1));
            $f->isDir() ? $z->addEmptyDir($rel) : $z->addFile($f->getPathname(), $rel);
        }
        $count = $z->numFiles;
        $z->close();
        $this->remove($work);

        CLI::write(sprintf('Done: %s (%s files, %.1f MB)', $zip, number_format($count), filesize($zip) / 1048576), 'green');
        CLI::write('Next: follow docs/DEPLOYMENT.md (upload, point the domain to public/, create .env from env.production.example).');
    }

    private function remove(string $path): void
    {
        if (is_file($path) || is_link($path)) {
            @unlink($path);

            return;
        }
        if (! is_dir($path)) {
            return;
        }
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST) as $f) {
            $f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname());
        }
        @rmdir($path);
    }
}
