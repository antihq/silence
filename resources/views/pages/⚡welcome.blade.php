<?php

use App\Haiku;
use Livewire\Component;

new class extends Component
{
    public string $haiku = '';

    public function mount(): void
    {
        $this->haiku = Haiku::generate();
    }

    public function generate(): void
    {
        $this->haiku = Haiku::generate();
    }
};
?>

<div
    x-data="{ copied: false }"
    class="min-h-screen flex justify-center pt-[30vh]"
>
    <div class="w-full max-w-md text-center space-y-8">
        <div class="space-y-2">
            <div class="flex items-center justify-center gap-4">
                <flux:heading size="xl">{{ $haiku }}</flux:heading>
                <div class="flex">
                    <flux:tooltip content="Copy to clipboard">
                        <flux:button
                            x-on:click="navigator.clipboard.writeText('{{ $haiku }}'); copied = true; setTimeout(() => copied = false, 2000)"
                            x-show="!copied"
                            variant="subtle"
                            size="xs"
                            icon="clipboard-document"
                        />
                    </flux:tooltip>

                    <flux:tooltip content="Copied!">
                        <flux:button
                            x-show="copied"
                            variant="subtle"
                            size="xs"
                            icon="clipboard-document-check"
                        />
                    </flux:tooltip>
                </div>
            </div>
            <flux:text>Your generated haiku name</flux:text>
        </div>

        <div class="flex gap-3 justify-center">
            <flux:button
                wire:click="generate"
                variant="primary"
                icon="sparkles"
            >
                Generate
            </flux:button>
        </div>
    </div>
</div>
