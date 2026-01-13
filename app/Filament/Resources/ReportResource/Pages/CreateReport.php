<?php

namespace App\Filament\Resources\ReportResource\Pages;

use Carbon\Carbon;
use Filament\Actions;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Filament\Resources\ReportResource;
use Filament\Resources\Pages\CreateRecord;

class CreateReport extends CreateRecord
{
    protected static string $resource = ReportResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['technician_id'] = Auth::id();
        return $data;
    }
    
    protected function afterCreate(): void
{
    DB::transaction(function () {

        $report = $this->record;
        $ticket = $report->ticket;

        foreach ($this->data['products'] as $item) {

            $product = Product::findOrFail($item['product_id']);

            $quantity = $item['quantity'];
            $price = $product->price;
            $subtotal = $price * $quantity;

            // Guardar en tabla pivot
            $report->products()->attach($product->id, [
                'quantity' => $quantity,
                'price' => $price,
                'subtotal' => $subtotal,
            ]);

            // Descontar stock
            $product->decrement('stock', $quantity);
        }

        // Cambiar estado del ticket
        $ticket->update([
            'status' => 'reparado',
            'end_date' => Carbon::now(),
        ]);
    });
}

}
