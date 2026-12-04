<div class="col-md-6">
    <x-card class="h-100">
        <div class="d-flex align-items-center justify-content-between">
            <div><div class="text-body-secondary small mb-2">@lang('Total Phonebooks')</div><div class="display-6 fw-bold">{{ number_format(\Arrocy\Phonebook\Models\Phonebook::where('user_id', auth()->id())->count()) }}</div></div>
            <span class="stat-icon"><i class="fa-solid fa-address-book"></i></span>
        </div>
        <a href="{{ route('phonebook.index') }}" class="small">@lang('Manage Phonebooks') <i class="fa-solid fa-arrow-right ms-1"></i></a>
    </x-card>
</div>
