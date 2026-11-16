<?php

/**
 * Small UI helpers so every page looks and behaves the same (Tailwind component classes from
 * resources/css/app.css). Field errors come from session('field_errors'); old input wins over the
 * stored value after a failed submit.
 */

if (! function_exists('ui_field_error')) {
    function ui_field_error(string $name): ?string
    {
        $errors = session('field_errors');

        return is_array($errors) ? ($errors[$name] ?? null) : null;
    }
}

if (! function_exists('ui_value')) {
    function ui_value(string $name, $default = null)
    {
        $old = old($name);

        return $old !== null ? $old : $default;
    }
}

if (! function_exists('ui_input_class')) {
    function ui_input_class(string $name): string
    {
        return ui_field_error($name) ? 'input input-error' : 'input';
    }
}

if (! function_exists('ui_wrap')) {
    function ui_wrap(string $name, string $label, string $control, ?string $hint = null, string $class = ''): string
    {
        $err  = ui_field_error($name);
        $html = '<div class="' . esc($class, 'attr') . '">';
        $html .= '<label for="f-' . esc($name, 'attr') . '" class="label">' . esc($label) . '</label>';
        $html .= $control;
        if ($err) {
            $html .= '<p class="mt-1 flex items-center gap-1 text-xs text-red-600">' . icon('alert-circle') . esc($err) . '</p>';
        } elseif ($hint) {
            $html .= '<p class="mt-1 text-xs text-stone-500">' . esc($hint) . '</p>';
        }

        return $html . '</div>';
    }
}

if (! function_exists('ui_input')) {
    /** @param array<string,string|int|bool> $attrs extra attributes (type, required, placeholder…) */
    function ui_input(string $name, string $label, $value = null, array $attrs = [], ?string $hint = null, string $class = ''): string
    {
        $attrs += ['type' => 'text'];
        $extra = '';
        foreach ($attrs as $k => $v) {
            if ($v === false || $v === null) {
                continue;
            }
            $extra .= $v === true ? ' ' . esc($k, 'attr') : ' ' . esc($k, 'attr') . '="' . esc((string) $v, 'attr') . '"';
        }
        if ($attrs['type'] === 'textarea') {
            $control = '<textarea id="f-' . esc($name, 'attr') . '" name="' . esc($name, 'attr') . '"' . str_replace(' type="textarea"', '', $extra) . ' class="' . ui_input_class($name) . '">' . esc((string) ui_value($name, $value)) . '</textarea>';
        } else {
            $control = '<input id="f-' . esc($name, 'attr') . '" name="' . esc($name, 'attr') . '" value="' . esc((string) ui_value($name, $value), 'attr') . '"' . $extra . ' class="' . ui_input_class($name) . '">';
        }

        return ui_wrap($name, $label, $control, $hint, $class);
    }
}

if (! function_exists('ui_select')) {
    /** @param array<string|int,string> $options value => label */
    function ui_select(string $name, string $label, array $options, $value = null, bool $required = false, ?string $placeholder = 'Select…', string $class = '', ?string $hint = null): string
    {
        $current = (string) ui_value($name, $value);
        $html    = '<select id="f-' . esc($name, 'attr') . '" name="' . esc($name, 'attr') . '"' . ($required ? ' required' : '') . ' class="' . ui_input_class($name) . '">';
        if ($placeholder !== null) {
            $html .= '<option value="">' . esc($placeholder) . '</option>';
        }
        foreach ($options as $v => $l) {
            $html .= '<option value="' . esc((string) $v, 'attr') . '"' . ((string) $v === $current ? ' selected' : '') . '>' . esc($l) . '</option>';
        }

        return ui_wrap($name, $label, $html . '</select>', $hint, $class);
    }
}

if (! function_exists('ui_checkbox')) {
    function ui_checkbox(string $name, string $label, bool $checked = false, ?string $hint = null): string
    {
        $old = old($name);
        $on  = session()->has('_ci_old_input') ? (bool) $old : $checked;

        return '<label class="flex items-start gap-3 text-sm"><input type="hidden" name="' . esc($name, 'attr') . '" value="0">'
            . '<input type="checkbox" name="' . esc($name, 'attr') . '" value="1"' . ($on ? ' checked' : '') . ' class="mt-0.5 h-4 w-4 rounded border-sand accent-brand-800">'
            . '<span><span class="font-medium text-stone-700">' . esc($label) . '</span>'
            . ($hint ? '<span class="block text-xs text-stone-500">' . esc($hint) . '</span>' : '') . '</span></label>';
    }
}

if (! function_exists('ui_label')) {
    /** Look up a label in Config\Alumni option lists, e.g. ui_label('employmentStatus', 'employed'). */
    function ui_label(string $list, ?string $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        return config('Alumni')->{$list}[$value] ?? $value;
    }
}

if (! function_exists('icon')) {
    /** Tabler icon (webfont), e.g. icon('users'). Decorative unless a label is given. */
    function icon(string $name, string $class = '', ?string $label = null): string
    {
        $aria = $label ? ' role="img" aria-label="' . esc($label, 'attr') . '"' : ' aria-hidden="true"';

        return '<i class="ti ti-' . esc($name, 'attr') . ($class ? ' ' . esc($class, 'attr') : '') . '"' . $aria . '></i>';
    }
}

if (! function_exists('status_badge')) {
    /** Badge for verification and other statuses. */
    function status_badge(string $status, ?string $label = null): string
    {
        $map = [
            'verified' => ['badge-green', 'circle-check'], 'approved' => ['badge-green', 'circle-check'],
            'published' => ['badge-green', 'broadcast'], 'open' => ['badge-green', 'player-play'], 'going' => ['badge-green', 'check'],
            'pending' => ['badge-amber', 'clock'], 'draft' => ['badge-gray', 'pencil'], 'maybe' => ['badge-amber', 'help'],
            'rejected' => ['badge-red', 'circle-x'], 'cancelled' => ['badge-red', 'ban'], 'not_going' => ['badge-gray', 'x'],
            'closed' => ['badge-gray', 'lock'], 'expired' => ['badge-gray', 'clock-off'],
        ];
        [$cls, $ic] = $map[$status] ?? ['badge-gray', 'point'];

        return '<span class="' . $cls . '">' . icon($ic, 'text-[13px]') . esc($label ?? ucfirst(str_replace('_', ' ', $status))) . '</span>';
    }
}

if (! function_exists('initials_avatar')) {
    function initials_avatar(string $first, string $last, string $size = 'h-10 w-10 text-sm', ?string $photoUrl = null): string
    {
        if ($photoUrl) {
            return '<img src="' . esc($photoUrl, 'attr') . '" alt="" class="' . esc($size, 'attr') . ' shrink-0 rounded-full object-cover ring-2 ring-white">';
        }

        return '<span class="' . esc($size, 'attr') . ' grid shrink-0 place-items-center rounded-full bg-gold-100 font-semibold text-gold-800 ring-2 ring-white">'
            . esc(mb_strtoupper(mb_substr($first, 0, 1) . mb_substr($last, 0, 1))) . '</span>';
    }
}

if (! function_exists('empty_state')) {
    function empty_state(string $icon, string $title, string $body = '', string $actionHtml = ''): string
    {
        return '<div class="empty">' . icon($icon, 'text-4xl text-gold-500') . '<p class="font-serif text-lg font-semibold text-brand-800">' . esc($title) . '</p>'
            . ($body ? '<p class="max-w-md text-sm text-stone-500">' . esc($body) . '</p>' : '') . ($actionHtml ? '<div class="mt-2">' . $actionHtml . '</div>' : '') . '</div>';
    }
}

if (! function_exists('time_ago')) {
    function time_ago(?string $datetime): string
    {
        if (! $datetime) {
            return '—';
        }
        $d = time() - strtotime($datetime);

        return match (true) {
            $d < 60 => 'just now',
            $d < 3600 => floor($d / 60) . ' min ago',
            $d < 86400 => floor($d / 3600) . ' h ago',
            $d < 86400 * 7 => floor($d / 86400) . ' d ago',
            default => date('M j, Y', strtotime($datetime)),
        };
    }
}

if (! function_exists('campus_img')) {
    /**
     * Campus imagery. Uses an official photo when one exists (public/assets/img/campus/<name>.jpg or .webp),
     * otherwise the illustrated placeholder <name>.svg.
     */
    function campus_img(string $name): string
    {
        foreach (['webp', 'jpg', 'jpeg', 'png'] as $ext) {
            if (is_file(FCPATH . "assets/img/campus/{$name}.{$ext}")) {
                return base_url("assets/img/campus/{$name}.{$ext}");
            }
        }

        return base_url("assets/img/campus/{$name}.svg");
    }
}

if (! function_exists('is_placeholder_img')) {
    function is_placeholder_img(string $name): bool
    {
        return str_ends_with(campus_img($name), '.svg');
    }
}

if (! function_exists('story_img')) {
    /** Story/feature image: uploaded file, or a campus illustration chosen by id so stories vary. */
    function story_img(?string $path, int $seed = 0): string
    {
        if ($path && is_file(FCPATH . 'uploads/stories/' . basename($path))) {
            return base_url('uploads/stories/' . basename($path));
        }

        return campus_img(['graduation', 'hall', 'reunion', 'library', 'careers', 'interview'][$seed % 6]);
    }
}
