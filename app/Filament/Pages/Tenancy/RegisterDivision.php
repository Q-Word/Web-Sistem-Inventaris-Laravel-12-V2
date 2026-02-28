<?php

namespace App\Filament\Pages\Tenancy;

use App\Models\Division;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Tenancy\RegisterTenant;
use Filament\Schemas\Schema;

class RegisterDivision extends RegisterTenant
{
    public static function canView(): bool
    {
        return auth()->user()->hasRole('super_admin');
        // return true;
    }

    public static function getLabel(): string
    {
        return 'Register team';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Name')
                    ->required()
                    ->unique(table: 'divisions', column: 'name' ),
                // ...
            ]);
    }

    protected function handleRegistration(array $data): Division
    {
        $Division = Division::create($data);

        $Division->users()->attach(auth()->user());

        return $Division;
    }
}
