<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('messages.ai_planner') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg flex flex-col" style="height: 70vh;">
                <!-- Chat Messages -->
                <div id="chat-window" class="flex-1 p-6 space-y-6 overflow-y-auto">
                    @forelse ($messages as $message)
                        <div class="chat-message @if($message->sender === 'user') text-right @endif">
                            <div class="inline-block p-4 rounded-lg @if($message->sender === 'user') bg-indigo-500 text-white @else bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-gray-100 @endif">
                                <div class="prose dark:prose-invert max-w-none prose-p:my-2 prose-headings:my-3">
                                    {!! \Illuminate\Support\Str::markdown($message->message) !!}
                                </div>
                            </div>
                            <div class="text-xs text-gray-500 mt-1">{{ $message->created_at->format('g:i A') }}</div>
                        </div>
                    @empty
                        <div class="text-center text-gray-500">
                            {{ __('Ask me anything to start planning your trip!') }}
                        </div>
                    @endforelse
                    <div id="loading-indicator" class="hidden chat-message">
                         <div class="inline-block p-4 rounded-lg bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                            <div class="flex items-center space-x-2">
                                <div class="w-2 h-2 bg-gray-500 rounded-full animate-pulse"></div>
                                <div class="w-2 h-2 bg-gray-500 rounded-full animate-pulse" style="animation-delay: 0.2s;"></div>
                                <div class="w-2 h-2 bg-gray-500 rounded-full animate-pulse" style="animation-delay: 0.4s;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Message Input -->
                <div class="p-4 bg-gray-100 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700">
                    <form id="chat-form">
                        @csrf
                        <div class="flex items-center space-x-4">
                            <x-textarea id="prompt" name="prompt" class="w-full" placeholder="{{ __('Describe your ideal trip...') }}" required></x-textarea>
                            <x-primary-button type="submit" id="submit-button">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                                  <path d="M3.478 2.404a.75.75 0 0 0-.926.941l2.432 7.905H13.5a.75.75 0 0 1 0 1.5H4.984l-2.432 7.905a.75.75 0 0 0 .926.94 60.519 60.519 0 0 0 18.445-8.986.75.75 0 0 0 0-1.218A60.517 60.517 0 0 0 3.478 2.404Z" />
                                </svg>
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chatWindow = document.getElementById('chat-window');
            const chatForm = document.getElementById('chat-form');
            const promptInput = document.getElementById('prompt');
            const submitButton = document.getElementById('submit-button');
            const loadingIndicator = document.getElementById('loading-indicator');

            // Scroll to the bottom of the chat window on load
            chatWindow.scrollTop = chatWindow.scrollHeight;

            chatForm.addEventListener('submit', async function (e) {
                e.preventDefault();
                const prompt = promptInput.value.trim();
                if (!prompt) return;

                // Disable form and show loading
                promptInput.value = '';
                promptInput.disabled = true;
                submitButton.disabled = true;

                // Display user's message immediately
                appendMessage(prompt, 'user');
                loadingIndicator.classList.remove('hidden');
                chatWindow.scrollTop = chatWindow.scrollHeight;

                try {
                    const response = await fetch("{{ route('ai.planner.generate', ['locale' => app()->getLocale()]) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_csrf"]').value,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ prompt: prompt })
                    });

                    if (!response.ok) {
                        const errorData = await response.json();
                        throw new Error(errorData.error || 'An unknown error occurred.');
                    }

                    const data = await response.json();
                    
                    // Display AI's response
                    appendMessage(data.aiMessage.message, 'ai');

                } catch (error) {
                    console.error('Error:', error);
                    appendMessage(`Error: ${error.message}`, 'ai', 'bg-red-500 text-white');
                } finally {
                    // Re-enable form
                    loadingIndicator.classList.add('hidden');
                    promptInput.disabled = false;
                    submitButton.disabled = false;
                    promptInput.focus();
                }
            });

            function appendMessage(content, sender, customClasses = '') {
                const messageWrapper = document.createElement('div');
                messageWrapper.classList.add('chat-message');
                if (sender === 'user') {
                    messageWrapper.classList.add('text-right');
                }

                const messageBubble = document.createElement('div');
                messageBubble.classList.add('inline-block', 'p-4', 'rounded-lg');
                
                if (customClasses) {
                    messageBubble.className += ` ${customClasses}`;
                } else if (sender === 'user') {
                    messageBubble.classList.add('bg-indigo-500', 'text-white');
                } else {
                    messageBubble.classList.add('bg-gray-200', 'dark:bg-gray-700', 'text-gray-900', 'dark:text-gray-100');
                }

                const proseDiv = document.createElement('div');
                proseDiv.classList.add('prose', 'dark:prose-invert', 'max-w-none', 'prose-p:my-2', 'prose-headings:my-3');
                // Use marked.js to parse markdown content
                proseDiv.innerHTML = marked.parse(content);
                messageBubble.appendChild(proseDiv);
                
                messageWrapper.appendChild(messageBubble);

                // Find and remove the loading indicator before appending the new message
                const existingLoader = document.getElementById('loading-indicator');
                if(existingLoader) {
                    chatWindow.insertBefore(messageWrapper, existingLoader);
                } else {
                     chatWindow.appendChild(messageWrapper);
                }

                chatWindow.scrollTop = chatWindow.scrollHeight;
            }
        });
    </script>
    @endpush
</x-app-layout>
