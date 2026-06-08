<x-app-layout>

<div class="max-w-7xl mx-auto py-6">

    <h2 class="text-2xl font-bold mb-4">
        Employees
    </h2>

    <table class="w-full border">

        <thead>
        <tr>
            <th>ID</th>
            <th>Photo</th>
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
                    {{ $employee->id }}
                </td>

                <td>

                    @if($employee->profile_photo)

                        <img
                            src="{{ asset('storage/'.$employee->profile_photo) }}"
                            width="50">

                    @endif

                </td>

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

                    <a
                        href="{{ route('admin.employees.show',$employee) }}"
                        class="text-blue-600">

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
