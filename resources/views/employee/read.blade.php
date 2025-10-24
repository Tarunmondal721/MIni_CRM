<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Show Employee Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">


                    <div class="mb-4">
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary btn-sm">
                            ← Back to Employees
                        </a>
                    </div>


                        <div class="mb-3">
                            <label for="name" class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" id="first_name"
                                class="form-control"
                                value="{{$data->first_name}}" readonly>
                          
                        </div>

                        <div class="mb-3">
                            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" id="last_name"
                                class="form-control"
                                value="{{ $data->last_name }}">
                        </div>

                        <div class="mb-3">
                            <label for="company_id" class="from-label">Company Name</label>
                            <input type="text" name="company_id" id="company_id"
                                class="form-control"
                                value="{{ $data->company->name }}" readonly>
                        </div>


                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email"
                                class="form-control "
                                value="{{$data->email) }}">
                          
                        </div>


                        <div class="mb-3">
                            <label for="website" class="form-label">Enter Phone</label>
                            <input type="number" name="phone" id="phone"
                                class="form-control"
                                value="{{ $data->phone }}">
                            
                        </div>
                        
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>