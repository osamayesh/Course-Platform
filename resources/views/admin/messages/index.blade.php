@extends('admin.layout')

@section('title', 'Contact Messages - Admin')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Contact Messages</h1>
            <p class="text-gray-600">Manage customer inquiries and messages</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
            Back to Dashboard
        </a>
    </div>
</div>

<!-- Statistics -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-2xl font-bold text-blue-700">{{ $messages->total() }}</div>
        <div class="text-gray-600">Total Messages</div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-2xl font-bold text-red-600">{{ $messages->where('status', 'new')->count() }}</div>
        <div class="text-gray-600">New Messages</div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-2xl font-bold text-yellow-600">{{ $messages->where('status', 'read')->count() }}</div>
        <div class="text-gray-600">Read Messages</div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-2xl font-bold text-green-600">{{ $messages->where('status', 'responded')->count() }}</div>
        <div class="text-gray-600">Responded</div>
    </div>
</div>

<!-- Messages Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-900">All Messages</h2>
    </div>
    
    @if($messages->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Issue Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($messages as $message)
                        <tr class="{{ $message->status === 'new' ? 'bg-red-50' : '' }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    {{ $message->status === 'new' ? 'bg-red-100 text-red-800' : 
                                       ($message->status === 'read' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                    {{ ucfirst($message->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $message->name }}</div>
                                <div class="text-sm text-gray-500">{{ $message->phone_number }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $message->contact_email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ ucfirst(str_replace('_', ' ', $message->issue_related_to)) }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ Str::limit($message->message, 50) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $message->created_at->format('M d, Y') }}</div>
                                <div class="text-sm text-gray-500">{{ $message->created_at->format('h:i A') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.messages.show', $message) }}" 
                                       class="text-blue-600 hover:text-blue-900">View</a>
                                    
                                    @if($message->status === 'new')
                                        <form action="{{ route('admin.messages.mark-read', $message) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-yellow-600 hover:text-yellow-900">Mark Read</button>
                                        </form>
                                    @endif
                                    
                                    @if($message->status !== 'responded')
                                        <form action="{{ route('admin.messages.mark-responded', $message) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-green-600 hover:text-green-900">Mark Responded</button>
                                        </form>
                                    @endif
                                    
                                    <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline" 
                                          onsubmit="return confirm('Are you sure you want to delete this message?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $messages->links() }}
        </div>
    @else
        <div class="p-6 text-center text-gray-500">
            <p>No contact messages found.</p>
        </div>
    @endif
</div>
@endsection 