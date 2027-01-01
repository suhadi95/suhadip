@props(['model' => null])

@if (app()->getLocale() !== config('localization.default_locale', 'id') && $model !== null && method_exists($model, 'hasTranslation') && ! $model->hasTranslation(app()->getLocale()))
    <div class="mb-6 rounded-md border border-line bg-surface-soft px-4 py-3 text-sm text-muted" role="status">
        {{ __('common.translation_unavailable_notice') }}
    </div>
@endif
