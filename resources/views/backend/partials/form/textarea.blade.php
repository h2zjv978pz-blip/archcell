<?php
$id                 = $id ?? $name;
$attr_id            = !isset($multiple) ? "id={$id}" : '';
$attr_for           = !isset($multiple) ? "for={$id}" : '';
$fc_classes         = "form-control" . (isset($fcClasses) ? ' ' . $fcClasses : '') . (!empty($wysiwyg) ? ' summernote' : '');
$attr_row           = "rows=" . ($row ?? '2');
?>

<div class="form-group">
    @if(isset($label))
        <label class="form-control-label {{ !empty($bnField) ? 'bangla-field-label' : '' }}" {{ $attr_for }}>
            {{ $label }}{{ isset($required) ? ' *' : '' }}
        </label>
    @endif
   <textarea name="{{ $name }}" {{ $attr_id }} data-toggle="autosize" {{ $attr_row }} placeholder="{{ $placeholder ?? '' }}" class="{{ $fc_classes }}" spellcheck="false">{{ $useOld ?? '' }}</textarea>
    @if(isset($help))
        <small class="form-text text-muted">{{ $help }}</small>
    @endif
</div>
