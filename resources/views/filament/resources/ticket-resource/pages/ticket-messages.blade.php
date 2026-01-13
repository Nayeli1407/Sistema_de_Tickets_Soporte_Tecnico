<x-filament::page>
    <div class="space-y-4">
        <h2 class="text-xl font-bold">
            Mensajes del Ticket #{{ $this->ticket->id }}
        </h2>

        {{-- Lista de mensajes --}}
        <div class="space-y-2">
            @foreach ($this->ticket->messages as $message)
                <div class="p-3 border rounded">
                    <strong>{{ $message->user->name }}</strong>
                    <p>{{ $message->message }}</p>
                </div>
            @endforeach
        </div>

        {{-- Formulario --}}
        <form wire:submit.prevent="sendMessage">
            <textarea
                wire:model.defer="newMessage"
                class="w-full rounded"
                placeholder="Escribe un mensaje..."
            ></textarea>

            <x-filament::button type="submit" class="mt-2">
                Enviar
            </x-filament::button>
        </form>
    </div>
</x-filament::page>
