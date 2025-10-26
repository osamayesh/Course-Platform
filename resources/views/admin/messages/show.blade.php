@extends('admin.layout')

@section('title', 'Contact Message - Admin')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Contact Message</h1>
            <p class="text-gray-600">Message from {{ $message->name }}</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.messages.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
                Back to Messages
            </a>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <!-- Message Header -->
    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">{{ $message->name }}</h2>
                <p class="text-gray-600">{{ $message->contact_email }}</p>
                <p class="text-gray-600">{{ $message->phone_number }}</p>
            </div>
            <div class="text-right">
                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                    {{ $message->status === 'new' ? 'bg-red-100 text-red-800' : 
                       ($message->status === 'read' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                    {{ ucfirst($message->status) }}
                </span>
                <p class="text-sm text-gray-500 mt-2">{{ $message->created_at->format('F j, Y \a\t g:i A') }}</p>
            </div>
        </div>
    </div>

    <!-- Message Details -->
    <div class="px-6 py-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Issue Type</h3>
                <p class="text-gray-700 bg-gray-100 px-3 py-2 rounded">
                    {{ ucfirst(str_replace('_', ' ', $message->issue_related_to)) }}
                </p>
            </div>
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Status</h3>
                <p class="text-gray-700">
                    <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                        {{ $message->status === 'new' ? 'bg-red-100 text-red-800' : 
                           ($message->status === 'read' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                        {{ ucfirst($message->status) }}
                    </span>
                </p>
            </div>
        </div>

        <div class="mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-3">Message</h3>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-gray-700 whitespace-pre-wrap">{{ $message->message }}</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex space-x-3">
            @if($message->status === 'new')
                <form action="{{ route('admin.messages.mark-read', $message) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded-md hover:bg-yellow-600">
                        Mark as Read
                    </button>
                </form>
            @endif

            @if($message->status !== 'responded')
                <form action="{{ route('admin.messages.mark-responded', $message) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600">
                        Mark as Responded
                    </button>
                </form>
            @endif

            <a href="mailto:{{ $message->contact_email }}?subject=Re: {{ ucfirst(str_replace('_', ' ', $message->issue_related_to)) }}&body=Hello {{ $message->name }},%0D%0A%0D%0AThank you for contacting us regarding {{ strtolower(str_replace('_', ' ', $message->issue_related_to)) }}.%0D%0A%0D%0A" 
               class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">
                Reply via Email
            </a>

            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline" 
                  onsubmit="return confirm('Are you sure you want to delete this message? This action cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600">
                    Delete Message
                </button>
            </form>
        </div>
    </div>

    <!-- Message Metadata -->
    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600">
            <div>
                <strong>Received:</strong> {{ $message->created_at->format('F j, Y \a\t g:i A') }}
            </div>
            <div>
                <strong>Last Updated:</strong> {{ $message->updated_at->format('F j, Y \a\t g:i A') }}
            </div>
            <div>
                <strong>Time Elapsed:</strong> {{ $message->created_at->diffForHumans() }}
            </div>
        </div>
    </div>
</div>
@endsection 