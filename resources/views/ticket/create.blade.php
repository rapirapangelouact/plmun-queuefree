@extends('layouts.app')

@section('title', 'Get a Ticket')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white fw-bold">
                    {{ $service->name }} Ticket
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('ticket.store') }}">
                        @csrf
                        <input type="hidden" name="service_id" value="{{ $service->id }}">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="student_name" value="{{ old('student_name') }}"
                                   class="form-control @error('student_name') is-invalid @enderror">
                            @error('student_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Student Number</label>
                            <input type="text" name="student_number" value="{{ old('student_number') }}"
                                   class="form-control @error('student_number') is-invalid @enderror">
                            @error('student_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        @if (count($purposes) > 0)
                            {{-- Dropdown 1: category (the last choice is always "Other") --}}
                            <div class="mb-3">
                                <label class="form-label">What do you need?</label>
                                <select name="purpose_category" id="purpose_category"
                                        class="form-select @error('purpose_category') is-invalid @enderror">
                                    <option value="">-- choose a category --</option>
                                    @foreach ($purposes as $categoryName => $items)
                                        <option value="{{ $categoryName }}"
                                            @selected(old('purpose_category') === $categoryName)>
                                            {{ $categoryName }}
                                        </option>
                                    @endforeach
                                    <option value="Other" @selected(old('purpose_category') === 'Other')>
                                        Other (not in the list)
                                    </option>
                                </select>
                                @error('purpose_category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Dropdown 2: items inside the chosen category --}}
                            <div class="mb-3" id="purpose_item_box">
                                <label class="form-label">Choose one</label>
                                <select name="purpose_item" id="purpose_item"
                                        class="form-select @error('purpose_item') is-invalid @enderror" disabled>
                                    <option value="">-- choose a category first --</option>
                                </select>
                                @error('purpose_item') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Text box: only shown when the student picks "Other" --}}
                            <div class="mb-3 d-none" id="purpose_other_box">
                                <label class="form-label">Please specify</label>
                                <input type="text" name="purpose_other" id="purpose_other" maxlength="100"
                                       value="{{ old('purpose_other') }}" placeholder="Type what you need"
                                       class="form-control @error('purpose_other') is-invalid @enderror">
                                @error('purpose_other') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        @else
                            {{-- This office has no dropdown choices yet, so use a plain box --}}
                            <div class="mb-3">
                                <label class="form-label">Purpose (optional)</label>
                                <input type="text" name="purpose_item" value="{{ old('purpose_item') }}"
                                       class="form-control @error('purpose_item') is-invalid @enderror">
                                @error('purpose_item') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        @endif

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Back</a>
                            <button class="btn btn-success">Get My Number</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if (count($purposes) > 0)
        <script>
            // All categories and their items, sent from Laravel
            const purposes = @json($purposes);
            const oldItem = @json(old('purpose_item'));

            const category = document.getElementById('purpose_category');
            const item = document.getElementById('purpose_item');
            const itemBox = document.getElementById('purpose_item_box');
            const otherBox = document.getElementById('purpose_other_box');

            // Show the "Please specify" box only when "Other" is chosen
            function showOtherBox() {
                const show = category.value === 'Other' || item.value === 'Other';
                otherBox.classList.toggle('d-none', !show);
            }

            // Fill the second dropdown based on the first one
            function fillItems() {
                const isOtherCategory = category.value === 'Other';
                const list = purposes[category.value] || [];

                // If the category itself is "Other", the second dropdown is not needed
                itemBox.classList.toggle('d-none', isOtherCategory);

                item.innerHTML = '';

                if (list.length === 0) {
                    item.innerHTML = '<option value="">-- choose a category first --</option>';
                    item.disabled = true;
                } else {
                    item.disabled = false;
                    item.innerHTML = '<option value="">-- choose one --</option>';

                    // Every category also gets "Other (please specify)" at the end
                    list.concat(['Other']).forEach(function (name) {
                        const option = document.createElement('option');
                        option.value = name;
                        option.textContent = (name === 'Other') ? 'Other (please specify)' : name;
                        if (name === oldItem) {
                            option.selected = true;
                        }
                        item.appendChild(option);
                    });
                }

                showOtherBox();
            }

            category.addEventListener('change', fillItems);
            item.addEventListener('change', showOtherBox);
            fillItems(); // runs once when the page opens (keeps your choices after an error)
        </script>
    @endif
@endsection
