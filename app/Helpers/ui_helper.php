<?php

/**
 * Small Tailwind form helpers so every form looks and behaves the same.
 * Field errors come from session('field_errors') (set by controllers on failed validation);
 * old input wins over the stored value after a failed submit.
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
        $base = 'w-full rounded-lg border px-3 py-2.5 focus:ring-2 focus:outline-none ';

        return $base . (ui_field_error($name)
            ? 'border-red-400 focus:border-red-500 focus:ring-red-100'
            : 'border-slate-300 focus:border-brand-500 focus:ring-brand-100');
    }
}

if (! function_exists('ui_wrap')) {
    function ui_wrap(string $name, string $label, string $control, ?string $hint = null, string $class = ''): string
    {
        $err  = ui_field_error($name);
        $html = '<div class="' . esc($class, 'attr') . '">';
        $html .= '<label for="f-' . esc($name, 'attr') . '" class="mb-1 block text-sm font-medium text-slate-700">' . esc($label) . '</label>';
        $html .= $control;
        if ($err) {
            $html .= '<p class="mt-1 text-xs text-red-600">' . esc($err) . '</p>';
        } elseif ($hint) {
            $html .= '<p class="mt-1 text-xs text-slate-500">' . esc($hint) . '</p>';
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
        $control = '<input id="f-' . esc($name, 'attr') . '" name="' . esc($name, 'attr') . '" value="' . esc((string) ui_value($name, $value), 'attr') . '"' . $extra . ' class="' . ui_input_class($name) . '">';

        return ui_wrap($name, $label, $control, $hint, $class);
    }
}

if (! function_exists('ui_select')) {
    /** @param array<string|int,string> $options value => label */
    function ui_select(string $name, string $label, array $options, $value = null, bool $required = false, ?string $placeholder = 'Select…', string $class = '', ?string $hint = null): string
    {
        $current = (string) ui_value($name, $value);
        $html    = '<select id="f-' . esc($name, 'attr') . '" name="' . esc($name, 'attr') . '"' . ($required ? ' required' : '') . ' class="' . ui_input_class($name) . ' bg-white">';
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
            . '<input type="checkbox" name="' . esc($name, 'attr') . '" value="1"' . ($on ? ' checked' : '') . ' class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand-600">'
            . '<span><span class="font-medium text-slate-700">' . esc($label) . '</span>'
            . ($hint ? '<span class="block text-xs text-slate-500">' . esc($hint) . '</span>' : '') . '</span></label>';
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
