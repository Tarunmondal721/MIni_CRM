<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Companies') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    
                    <div class="d-flex justify-content-end mb-3">
                        <a href="{{ route('companies.create') }}" class="btn btn-primary">
                            + Add Company
                        </a>
                    </div>

                    
                    @if(isset($companies) && $companies->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Website</th>
                                        <th>Logo</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($companies as $index => $company)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $company->name }}</td>
                                            <td>{{ $company->email }}</td>
                                            <td>
                                                @if($company->website)
                                                    <a href="{{ $company->website }}" target="_blank">{{ $company->website??'N/A' }}</a>
                                                
                                                @endif
                                            </td>
                                            <td>
                                                @if($company->logo)
                                                    <img src="{{ asset('storage/'.$company->logo) }}" alt="Logo" width="60" height="60" class="rounded">
                                                @else
                                                    <span class="text-muted">No Logo</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('companies.edit', $company->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                                 <a href="{{ route('companies.show', $company->id) }}" class="btn btn-sm btn-primary">Show</a>

                                                <form action="{{ route('companies.destroy', $company->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this company?')">Delete</button>
                                                </form>

                                                
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                       
                        <div class="mt-3">
                            {{ $companies->links() }}
                        </div>
                    @else
                        <p class="text-center text-gray-500">No Companies Found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
