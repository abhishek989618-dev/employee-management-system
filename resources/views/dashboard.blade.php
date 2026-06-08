<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-6">

        @if(auth()->user()->role === 'admin')

            {{-- Admin Dashboard --}}

            <div class="max-w-7xl mx-auto">

                <div class="grid grid-cols-2 gap-4 mb-6">

                    <div class="bg-white p-6 rounded shadow">
                        <h3>Total Employees</h3>
                        <h1 class="text-3xl">
                            {{ $totalEmployees }}
                        </h1>
                    </div>

                    <div class="bg-white p-6 rounded shadow">
                        <h3>Total Certificates</h3>
                        <h1 class="text-3xl">
                            {{ $totalCertificates }}
                        </h1>
                    </div>

                </div>

                <div class="bg-white p-6 rounded shadow">

                    <h3 class="mb-4 text-lg font-bold">
                        Employees
                    </h3>

                    <table class="w-full">

                        <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Action</th>
                        </tr>
                        </thead>

                        <tbody>

                        @foreach($employees as $employee)

                            <tr>

                                <td>
                                    {{ $employee->full_name }}
                                </td>

                                <td>
                                    {{ $employee->email }}
                                </td>

                                <td>
                                    {{ $employee->phone }}
                                </td>

                                <td>

                                    <a href="{{ route('admin.employees.show',$employee) }}">
                                        View
                                    </a>

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                    <div class="mt-4">
                        {{ $employees->links() }}
                    </div>

                </div>

            </div>

        @else

            {{-- Employee Dashboard --}}

            <div class="max-w-5xl mx-auto">

                <div class="bg-white p-6 rounded shadow">

                    <h3 class="text-lg font-bold mb-4">
                        My Profile
                    </h3>

                    @if($profile)

                        <p>
                            <strong>Name:</strong>
                            {{ auth()->user()->name }}
                        </p>

                        <p>
                            <strong>Phone:</strong>
                            {{ $profile->phone }}
                        </p>

                        <p>
                            <strong>City:</strong>
                            {{ $profile->city }}
                        </p>

                        <p>
                            <strong>Country:</strong>
                            {{ $profile->country }}
                        </p>

                        <a
                            href="{{ route('profile.edit') }}"
                            class="text-blue-600">
                            Edit Profile
                        </a>

                    @else

                        <a
                            href="{{ route('profile.edit') }}"
                            class="text-blue-600">
                            Create Profile
                        </a>

                    @endif

                </div>

            </div>

        @endif

    </div>

</x-app-layout>