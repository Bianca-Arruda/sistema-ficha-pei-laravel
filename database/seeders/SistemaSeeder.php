<?php namespace Database\Seeders;

use App\Models\Aluno;
use App\Models\Permission;
use App\Models\Responsavel;
use App\Models\Role;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SistemaSeeder extends Seeder
{
    public function run(): void
    {
        $permissoes = ['menu-escola-fichapei', 'menu-escola-fichapei-gerar', 'menu-escola-fichapei-listar', 'fichapei-visualizar', 'fichapei-gerar', 'fichapei-imprimir',];
        $permissions = [];
        foreach ($permissoes as $nome) {
            $permissions[$nome] = Permission::firstOrCreate(['name' => $nome], ['description' => 'Permissão: ' . $nome]);
        }
        $administrador = Role::firstOrCreate(['name' => 'administrador'], ['description' => 'Administrador do sistema']);
        $funcionario = Role::firstOrCreate(['name' => 'funcionario'], ['description' => 'Funcionário da escola']);
        $administrador->permissions()->sync(collect($permissions)->pluck('id')->toArray());
        $funcionario->permissions()->sync(collect($permissions)->pluck('id')->toArray());
        $admin = User::firstOrCreate(['email' => 'admin@escola.local'], ['name' => 'Administrador', 'password' => Hash::make('12345678'),]);
        $admin->roles()->syncWithoutDetaching([$administrador->id,]);
        $professor = User::firstOrCreate(['email' => 'funcionario@escola.local'], ['name' => 'Funcionário Teste', 'password' => Hash::make('12345678'),]);
        $professor->roles()->syncWithoutDetaching([$funcionario->id,]);
        $turma = Turma::firstOrCreate(['nome' => 'Infantil 4', 'ano' => date('Y'),], ['periodo' => 'Matutino', 'ativo' => true,]);
        $responsavel = Responsavel::firstOrCreate(['email' => 'maria.responsavel@exemplo.local',], ['nome' => 'Maria da Silva', 'grau_parentesco' => 'Mãe', 'telefone' => '(67) 99999-9999', 'endereco' => 'Rua Exemplo, 100',]);
        $aluno = Aluno::firstOrCreate(['nome' => 'João da Silva',], ['nascimento' => '2021-05-15', 'sexo' => 'Masculino', 'responsavel_id' => $responsavel->id, 'ativo' => true,]);
    }
}
