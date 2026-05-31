@extends('layouts.admin')

@section('title', 'Site Settings')
@section('page_title', 'Site Settings')

@section('content')
@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
    <i class="fas fa-check-circle text-green-600"></i>{{ session('success') }}
</div>
@endif

<form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf @method('PUT')

    @php
        // Static class strings — dynamic Tailwind classes don't survive purge
        $groupMeta = [
            'about'   => ['label' => 'About ORIC',       'icon' => 'fa-info-circle', 'header' => 'bg-green-50 border-green-100',  'icon_class' => 'text-green-600'],
            'contact' => ['label' => 'Contact Info',      'icon' => 'fa-phone',       'header' => 'bg-blue-50 border-blue-100',    'icon_class' => 'text-blue-600'],
            'social'  => ['label' => 'Social Media URLs', 'icon' => 'fa-share-alt',   'header' => 'bg-purple-50 border-purple-100','icon_class' => 'text-purple-600'],
            'general' => ['label' => 'General',           'icon' => 'fa-cog',         'header' => 'bg-gray-50 border-gray-100',    'icon_class' => 'text-gray-600'],
        ];
        $typeAttrs = [
            'text'     => ['type' => 'text',  'tag' => 'input'],
            'email'    => ['type' => 'email', 'tag' => 'input'],
            'phone'    => ['type' => 'tel',   'tag' => 'input'],
            'url'      => ['type' => 'url',   'tag' => 'input'],
            'textarea' => ['type' => '',      'tag' => 'textarea'],
        ];
    @endphp

    <div class="space-y-8">
        @foreach($settings as $group => $groupSettings)
        @php $meta = $groupMeta[$group] ?? $groupMeta['general']; @endphp
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="border-b px-6 py-4 flex items-center gap-3 {{ $meta['header'] }}">
                <i class="fas {{ $meta['icon'] }} {{ $meta['icon_class'] }}"></i>
                <h2 class="font-semibold text-gray-700">{{ $meta['label'] }}</h2>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach($groupSettings as $setting)
                @php $attrs = $typeAttrs[$setting->type] ?? $typeAttrs['text']; @endphp
                <div class="{{ $attrs['tag'] === 'textarea' ? 'col-span-2' : '' }}">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">{{ $setting->label }}</label>
                    @if($attrs['tag'] === 'textarea')
                    <textarea name="{{ $setting->key }}" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">{{ old($setting->key, $setting->value) }}</textarea>
                    @else
                    <input type="{{ $attrs['type'] }}" name="{{ $setting->key }}"
                           value="{{ old($setting->key, $setting->value) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit" class="bg-green-700 text-white px-8 py-2.5 rounded-lg hover:bg-green-600 transition font-medium text-sm">
            <i class="fas fa-save mr-2"></i>Save All Settings
        </button>
    </div>
</form>
@endsection