<?php
/**
 * FormBuilder
 * 
 * Reduces 100+ repeated form patterns to reusable methods.
 * Eliminates code duplication for HTML form generation.
 */
class FormBuilder
{
    private string $prefix = '';
    private array $errors = [];
    private bool $showErrors = true;

    public function __construct(string $prefix = '', array $errors = [])
    {
        $this->prefix = $prefix;
        $this->errors = $errors;
    }

    /**
     * Generate a text input field
     */
    public function textInput(
        string $name,
        string $label,
        $value = '',
        bool $disabled = false,
        string $placeholder = '',
        string $title = ''
    ): string {
        $id = $this->escapeId($name);
        $error = $this->getError($name);
        
        $html = '<div class="input-group mb-2">';
        $html .= '<label class="input-group-text" for="' . $id . '">' . htmlspecialchars($label) . '</label>';
        $html .= '<input type="text" ';
        $html .= 'name="' . htmlspecialchars($name) . '" ';
        $html .= 'id="' . $id . '" ';
        $html .= 'value="' . htmlspecialchars($value ?? '') . '" ';
        $html .= 'class="form-control' . ($error ? ' is-invalid' : '') . '" ';
        if ($disabled) $html .= 'disabled ';
        if ($placeholder) $html .= 'placeholder="' . htmlspecialchars($placeholder) . '" ';
        if ($title) $html .= 'title="' . htmlspecialchars($title) . '" ';
        $html .= '>';
        if ($error) $html .= '<div class="invalid-feedback">' . htmlspecialchars($error) . '</div>';
        $html .= '</div>';
        
        return $html;
    }

    /**
     * Generate a select/dropdown field
     */
    public function select(
        string $name,
        string $label,
        array $options,
        $selected = '',
        bool $disabled = false,
        string $title = '',
        bool $includeEmpty = true
    ): string {
        $id = $this->escapeId($name);
        $error = $this->getError($name);
        
        $html = '<div class="input-group mb-2">';
        $html .= '<label class="input-group-text" for="' . $id . '">' . htmlspecialchars($label) . '</label>';
        $html .= '<select name="' . htmlspecialchars($name) . '" ';
        $html .= 'id="' . $id . '" ';
        $html .= 'class="form-select' . ($error ? ' is-invalid' : '') . '" ';
        if ($disabled) $html .= 'disabled ';
        if ($title) $html .= 'title="' . htmlspecialchars($title) . '" ';
        $html .= '>';
        
        if ($includeEmpty) {
            $html .= '<option value="">-- Select --</option>';
        }
        
        foreach ($options as $key => $label_text) {
            $html .= '<option value="' . htmlspecialchars($key) . '" ';
            if ($selected == $key) $html .= 'selected ';
            $html .= '>' . htmlspecialchars($label_text) . '</option>';
        }
        
        $html .= '</select>';
        if ($error) $html .= '<div class="invalid-feedback">' . htmlspecialchars($error) . '</div>';
        $html .= '</div>';
        
        return $html;
    }

    /**
     * Generate a checkbox field
     */
    public function checkbox(
        string $name,
        string $label,
        $value = '1',
        bool $checked = false,
        bool $disabled = false,
        string $title = ''
    ): string {
        $id = $this->escapeId($name);
        
        $html = '<div class="form-check form-switch mb-2">';
        if ($disabled) {
            $html .= '<input type="hidden" name="' . htmlspecialchars($name) . '" value="">';
        }
        $html .= '<input type="checkbox" ';
        $html .= 'class="form-check-input" ';
        $html .= 'id="' . $id . '" ';
        $html .= 'name="' . htmlspecialchars($name) . '" ';
        $html .= 'value="' . htmlspecialchars($value) . '" ';
        if ($checked) $html .= 'checked ';
        if ($disabled) $html .= 'disabled ';
        if ($title) $html .= 'title="' . htmlspecialchars($title) . '" ';
        $html .= '>';
        $html .= '<label class="form-check-label" for="' . $id . '">';
        $html .= htmlspecialchars($label);
        $html .= '</label>';
        $html .= '</div>';
        
        return $html;
    }

    /**
     * Generate a textarea field
     */
    public function textarea(
        string $name,
        string $label,
        $value = '',
        bool $disabled = false,
        int $rows = 4,
        string $placeholder = '',
        string $title = '',
        bool $useEditor = false
    ): string {
        $id = $this->escapeId($name);
        $error = $this->getError($name);
        
        $html = '<div class="mb-2">';
        $html .= '<label class="input-group-text" for="' . $id . '">' . htmlspecialchars($label) . '</label>';
        $html .= '<textarea ';
        $html .= 'name="' . htmlspecialchars($name) . '" ';
        $html .= 'id="' . $id . '" ';
        $html .= 'rows="' . $rows . '" ';
        $html .= 'class="form-control' . ($useEditor ? ' CKeditor' : '') . ($error ? ' is-invalid' : '') . '" ';
        if ($disabled) $html .= 'disabled ';
        if ($placeholder) $html .= 'placeholder="' . htmlspecialchars($placeholder) . '" ';
        if ($title) $html .= 'title="' . htmlspecialchars($title) . '" ';
        $html .= '>';
        $html .= htmlspecialchars($value ?? '');
        $html .= '</textarea>';
        if ($error) $html .= '<div class="invalid-feedback">' . htmlspecialchars($error) . '</div>';
        $html .= '</div>';
        
        return $html;
    }

    /**
     * Generate a hidden input field
     */
    public function hidden(string $name, $value = ''): string
    {
        return '<input type="hidden" name="' . htmlspecialchars($name) . '" value="' . htmlspecialchars($value ?? '') . '">';
    }

    /**
     * Generate a date/datetime input field
     */
    public function dateTimeInput(
        string $name,
        string $label,
        $value = '',
        bool $disabled = false,
        string $title = ''
    ): string {
        $id = $this->escapeId($name);
        $error = $this->getError($name);
        
        $html = '<div class="input-group mb-2 date">';
        $html .= '<label class="input-group-text" for="' . $id . '">' . htmlspecialchars($label) . '</label>';
        $html .= '<input type="datetime-local" ';
        $html .= 'name="' . htmlspecialchars($name) . '" ';
        $html .= 'id="' . $id . '" ';
        $html .= 'value="' . htmlspecialchars($value ?? '') . '" ';
        $html .= 'class="form-control' . ($error ? ' is-invalid' : '') . '" ';
        if ($disabled) $html .= 'disabled ';
        if ($title) $html .= 'title="' . htmlspecialchars($title) . '" ';
        $html .= '>';
        if ($error) $html .= '<div class="invalid-feedback">' . htmlspecialchars($error) . '</div>';
        $html .= '</div>';
        
        return $html;
    }

    /**
     * Generate a number input field
     */
    public function numberInput(
        string $name,
        string $label,
        $value = '',
        $min = null,
        $max = null,
        $step = '1',
        bool $disabled = false,
        string $suffix = ''
    ): string {
        $id = $this->escapeId($name);
        $error = $this->getError($name);
        
        $html = '<div class="input-group mb-2">';
        $html .= '<label class="input-group-text" for="' . $id . '">' . htmlspecialchars($label) . '</label>';
        $html .= '<input type="number" ';
        $html .= 'name="' . htmlspecialchars($name) . '" ';
        $html .= 'id="' . $id . '" ';
        $html .= 'value="' . htmlspecialchars($value ?? '') . '" ';
        $html .= 'step="' . $step . '" ';
        $html .= 'class="form-control' . ($error ? ' is-invalid' : '') . '" ';
        if ($min !== null) $html .= 'min="' . $min . '" ';
        if ($max !== null) $html .= 'max="' . $max . '" ';
        if ($disabled) $html .= 'disabled ';
        $html .= '>';
        if ($suffix) $html .= '<span class="input-group-text">' . htmlspecialchars($suffix) . '</span>';
        if ($error) $html .= '<div class="invalid-feedback">' . htmlspecialchars($error) . '</div>';
        $html .= '</div>';
        
        return $html;
    }

    /**
     * Generate a button
     */
    public function button(
        string $text,
        string $type = 'button',
        string $class = 'btn btn-primary',
        string $onClick = ''
    ): string {
        $html = '<button type="' . htmlspecialchars($type) . '" ';
        $html .= 'class="' . htmlspecialchars($class) . '" ';
        if ($onClick) $html .= 'onclick="' . htmlspecialchars($onClick) . '" ';
        $html .= '>' . htmlspecialchars($text) . '</button>';
        
        return $html;
    }

    /**
     * Generate a fieldset with legend
     */
    public function fieldset(
        string $legend,
        string $content,
        string $class = ''
    ): string {
        $html = '<fieldset class="' . htmlspecialchars($class) . '">';
        $html .= '<legend class="fs-6">' . htmlspecialchars($legend) . '</legend>';
        $html .= $content;
        $html .= '</fieldset>';
        
        return $html;
    }

    /**
     * Get error message for a field
     */
    private function getError(string $name): ?string
    {
        return $this->errors[$name] ?? null;
    }

    /**
     * Escape string for use as HTML ID
     */
    private function escapeId(string $name): string
    {
        return preg_replace('/[^a-zA-Z0-9_-]/', '_', $name);
    }

    /**
     * Set validation errors
     */
    public function setErrors(array $errors): self
    {
        $this->errors = $errors;
        return $this;
    }
}
?>
