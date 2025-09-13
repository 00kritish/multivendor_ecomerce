<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Models\Company;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Companies\CompanyResource;

class ListCompanies extends ListRecords
{
    protected static string $resource = CompanyResource::class;

    protected function getHeaderActions(): array
    {
       if(Company::count()==0){
         return [
            CreateAction::make(),
        ];
       }
       return [];
    }
}
