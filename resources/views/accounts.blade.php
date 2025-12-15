@extends('layouts.app')

@section('title', 'Accounts')
@section('page_heading', 'Accounts')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Accounts</h2>

        <button id="open-add-user-modal" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-150 ease-in-out flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Add Account
        </button>
    </div>

    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-blue-900 text-white">
                <tr>
                    <th class="py-3 px-6 text-left">#</th>
                    <th class="py-3 px-6 text-left">Name</th>
                    <th class="py-3 px-6 text-left">Email</th>
                    <th class="py-3 px-6 text-left">Role</th>
                    <th class="py-3 px-6 text-left">Created At</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($users as $user)
                <tr class="hover:bg-blue-50">
                    <td class="py-3 px-6">{{ $loop->iteration }}</td>
                    <td class="py-3 px-6">{{ $user->name }}</td>
                    <td class="py-3 px-6">{{ $user->email }}</td>
                    <td class="py-3 px-6">{{ $user->role ?? 'Registrar' }}</td>
                    <td class="py-3 px-6">{{ $user->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Add user modal -->
    <div id="add-user-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Create New Account</h3>
                <div class="mt-2 px-7 py-3">

                    <form action="{{ route('accounts.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="name" class="block text-left text-sm font-medium text-gray-700">Name</label>
                            <input type="text" name="name" id="name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2 border">
                        </div>

                        <div class="mb-4">
                            <label for="email" class="block text-left text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" id="email" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2 border">
                        </div>

                        <div class="mb-4">
                            <label for="password" class="block text-left text-sm font-medium text-gray-700">Password</label>
                            <input type="password" name="password" id="password" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2 border">
                        </div>

                        <div class="mb-4">
                            <label for="role" class="block text-left text-sm font-medium text-gray-700">Role</label>
                            <select name="role" id="role" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2 border bg-white">
                                <option value="Registrar">Registrar</option>
                                <option value="Faculty">Faculty</option>
                                <option value="CED">CED</option>
                            </select>
                        </div>

                        <div class="mb-6" id="program-field" style="display: none;">
                            <label for="program" class="block text-left text-sm font-medium text-gray-700">Program</label>
                            <input type="text" name="program" id="program" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2 border">
                        </div>

                        <div class="items-center px-4 py-3">
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                Save Account
                            </button>
                            <button type="button" id="close-add-user-modal" class="mt-3 px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-600 focus:outline-none">
                                Cancel
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const openModalButton = document.getElementById('open-add-user-modal');
        const closeModalButton = document.getElementById('close-add-user-modal');
        const modal = document.getElementById('add-user-modal');
        const roleSelect = document.getElementById('role');
        const programField = document.getElementById('program-field');
        const programInput = document.getElementById('program');

        if (openModalButton) openModalButton.addEventListener('click', () => modal.classList.remove('hidden'));
        if (closeModalButton) closeModalButton.addEventListener('click', () => modal.classList.add('hidden'));

        // Close modal when clicking outside
        if (modal) modal.addEventListener('click', (e) => { if (e.target === modal) modal.classList.add('hidden'); });

        // Toggle program field visibility/requirement based on role selection
        function updateProgramField() {
            const role = roleSelect ? roleSelect.value : null;
            if (role === 'Faculty') {
                programField.style.display = '';
                programInput.setAttribute('required', 'required');
            } else {
                programField.style.display = 'none';
                programInput.removeAttribute('required');
                programInput.value = '';
            }
        }

        if (roleSelect) {
            roleSelect.addEventListener('change', updateProgramField);
            // Initialize on load
            updateProgramField();
        }
    });
</script>
@endsection