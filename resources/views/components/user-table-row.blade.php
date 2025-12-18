@props(['user'])

<tr data-user-id="{{ $user->id }}">
    <td class="px-6 py-4">
        <div class="flex items-center gap-3">
            <img src="{{ $user->profileImage ? asset($user->profileImage->file_path) : asset('fallback.jpg') }}" 
                alt="{{ $user->name }}" 
                class="w-8 h-8 rounded-full object-cover"
            >
            <a href="/users/{{ $user->id }}" class="text-sm font-medium text-gray-900 hover:text-orange-600">
                {{ $user->name }}
            </a>
        </div>
    </td>
    <td class="px-6 py-4 text-sm text-gray-500">{{ $user->email }}</td>
    <td class="px-6 py-4 text-center">
        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
            @if($user->status === 'active') bg-green-100 text-green-800
            @elseif($user->status === 'blocked') bg-red-100 text-red-800
            @else bg-gray-100 text-gray-800
            @endif">
            {{ ucfirst($user->status) }}
        </span>
    </td>
    <td class="px-6 py-4">
        <div class="flex gap-1 flex-wrap justify-center">
            @foreach($user->roles as $role)
                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                    @if($role->name === 'admin') bg-red-100 text-red-800
                    @elseif($role->name === 'contributor') bg-blue-100 text-blue-800
                    @endif">
                    {{ ucfirst($role->name) }}
                </span>
            @endforeach
        </div>
    </td>
    <td class="px-6 py-4 text-sm text-center text-gray-900">{{ $user->articles_count }}</td>
    <td class="px-6 py-4 text-sm text-center text-gray-900">{{ $user->reputation }}</td>
    <td class="px-6 py-4 text-sm text-center text-gray-500">{{ $user->created_at->format('Y-m-d') }}</td>
    <td class="px-6 py-4">
        <div class="flex justify-end gap-2">
            
            @if($user->status === 'deleted')
                <span 
                    class="px-3 py-1 text-xs font-medium text-black bg-gray-100 text-gray-800 rounded-lg hover:bg-grey-700">
                    Deleted
                </span>
            @else


            @if($user->status === 'active')
                @if(!$user->isAdmin())
                    <button onclick="blockUser({{ $user->id }})" 
                            class="px-3 py-1 text-xs font-medium text-white bg-red-600 rounded-lg hover:bg-red-700">
                        Block
                    </button>

                    <button onclick="deleteUser({{ $user->id }})" 
                        class="px-3 py-1 text-xs font-medium text-white bg-gray-600 rounded-lg hover:bg-gray-700">
                    Delete
                    </button>

                   
                @endif
            @elseif($user->status === 'blocked')
                <button onclick="unblockUser({{ $user->id }})" 
                        class="px-3 py-1 text-xs font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">
                    Unblock
                </button>
                <button onclick="deleteUser({{ $user->id }})" 
                        class="px-3 py-1 text-xs font-medium text-white bg-gray-600 rounded-lg hover:bg-gray-700">
                    Delete
                    </button>
            @endif

            @if(!$user->isAdmin())
                <button onclick="promoteToAdmin({{ $user->id }})" 
                        class="px-3 py-1 text-xs font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    Promote
                </button>
            @endif
            @endif
        </div>
    </td>
</tr>
