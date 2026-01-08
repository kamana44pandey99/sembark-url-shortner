<x-app-layout>

@if ($errors->any())
    <div class="mb-4">
        <ul class="text-sm text-red-600">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form method="POST" action="{{route('invite.create')}}" align="center" class="mt-4">
    @csrf
    <h3 >Invite User</h3>
    <select name="role" class="form-control mt-3">
        <option value="Admin">Admin</option>
        @if(!auth()->user()->hasAnyRole(['SuperAdmin']))
        <option value="Member">Member</option>
        @endif
    </select>
    
    <input type="email" name="email" placeholder="Email" class="form-control" required>

    <button type="submit">Invite</button>
</form>
</x-app-layout>
