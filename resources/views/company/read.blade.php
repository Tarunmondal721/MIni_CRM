<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Show Company Details') }}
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

                    {{-- Form Start --}}
                  
                        <div class="mb-3">
                            <label for="name" class="form-label">Company Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{$data->name}}" readonly>
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ $data->email }}" readonly>
                        </div>

                        
                        <div class="mb-3">
                            <label for="website" class="form-label">Website</label>
                            <input type="text" name="website" id="website"
                                   class="form-control @error('website') is-invalid @enderror"
                                   value="{{ $data->website }}" readonly>
                        </div>

                        
                        <div class="mb-4">
                            <label for="logo" class="form-label">Company Logo (min 100x100)</label>
                            <img src="{{ asset('storage/'.$data->logo) }}" width="100" height="100" alt="Company Logo">
                        </div>

                       
                    
                   
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
