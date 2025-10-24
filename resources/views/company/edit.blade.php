<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Company') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">


                    <div class="mb-4">
                        <a href="{{ route('companies.index') }}" class="btn btn-secondary btn-sm">
                            ← Back to Companies
                        </a>
                    </div>


                    <form action="{{ route('companies.update',$data->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label">Company Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{old('name',$data->name)}}">
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email',$data->email) }}">
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="mb-3">
                            <label for="website" class="form-label">Website</label>
                            <input type="text" name="website" id="website"
                                class="form-control @error('website') is-invalid @enderror"
                                value="{{ old('website',$data->website) }}">
                            @error('website')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="mb-4">
                            <label for="logo" class="form-label">Company Logo (min 100x100)</label>
                            <input
                                type="file"
                                name="logo"
                                id="logo"
                                class="form-control @error('logo') is-invalid @enderror"
                                accept="image/*">

                            {{-- Validation Error --}}
                            @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if(isset($data) && $data->logo)
                            <div class="mt-3">
                                <p>Current Logo:</p>
                                <img src="{{ asset('storage/' . $data->logo) }}"alt="Company Logo"width="120"height="120"class="border rounded">
                            </div>
                            @endif
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4">
                                Update Company
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>