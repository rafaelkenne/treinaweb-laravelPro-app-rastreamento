 php artisan make:enum Enums/FreteStatus
 criar um Enum 
 enum serve para criar um 'estado'
 Ex:
 enum FreteStatus: string
{
    case EM_TRANSITO = 'Em trânsito';
    case SAIU_PARA_ENTREGA = 'Saiu para entrega';
    case ENTREGUE = 'Entregue';
}

Vá para o model correspondente

    protected $casts = [
        'status' => FreteStatus::class
    ];


usar o fillament php para criar o painel o painel adminstrativo

php artisan make:filament-resource Cliente --view


Olha no migrate e cria os mesmos campos da tabela
php artisan make:filament-resource Frete --view --generate


Criar o resource do filament (sempre ter o mesmo nome da Model)


Relation menager - > criar comportamento de relacionamentos
php artisan make:filament-relation-manager FreteResource etapas descricao

1 item -> o resource que vai ser criado essa relação
2 item -> nome do relacionamento dentro do model
3 item -> campo da etapa que vai mostrar o registro

Traduzir a aplicação
laravel-ptBR-localization
https://github.com/lucascudo/laravel-pt-BR-localization
