<?php

namespace Database\Seeders;

use App\Models\HornbostelSachsLevel;
use App\Models\HornbostelSachsSuffix;
use Illuminate\Database\Seeder;

class HornbostelSachsSeeder extends Seeder
{
    public function run(): void
    {
        $idiofones = $this->upsertLevel(null, '1', 'Idiofones', 'A matéria do instrumento produz o som por meio de sua própria rigidez e elasticidade, sem auxílio de cordas ou membranas tensionadas.', 1);
        $this->upsertLevel(null, '2', 'Membranofones', 'O som é produzido pela vibração de membranas fortemente tensionadas.', 1);
        $cordofones = $this->upsertLevel(null, '3', 'Cordofones', 'Uma ou mais cordas estão tensionadas entre pontos fixos.', 1);
        $this->upsertLevel(null, '4', 'Aerofones', 'O próprio ar é o agente primário da vibração sonora.', 1);
        $this->upsertLevel(null, '5', 'Eletrofones', 'O som é produzido, modificado ou amplificado por circuitos elétricos ou síntese eletrônica.', 1);

        // Subníveis de Idiofones (exemplos do artigo SICIM)
        $idiofonesPercutidos = $this->upsertLevel($idiofones->id, '11', 'Idiofones percutidos', 'O instrumento é posto a vibrar por meio de percussão.', 2);
        $idiofonesIndiretos = $this->upsertLevel($idiofonesPercutidos->id, '112', 'Idiofones percutidos indiretamente', 'O executante não realiza o movimento de percussão diretamente sobre o corpo sonoro; a percussão resulta de outro movimento.', 3);
        $idiofonesRaspados = $this->upsertLevel($idiofonesIndiretos->id, '112.2', 'Idiofones raspados', 'O executante realiza movimento de raspagem direta ou indireta sobre superfície dentada.', 4);
        $this->upsertLevel($idiofonesRaspados->id, '112.24', 'Matracas / Rodas dentadas raspadas', 'Roda dentada cujo eixo serve de cabo, com lingueta em moldura giratória que estala contra os dentes.', 5);

        $idiofonesFlexao = $this->upsertLevel($idiofones->id, '12', 'Idiofones de flexão', 'Uma ou mais lâminas fixadas em uma extremidade são flexionadas e liberadas para vibrar.', 2);
        $idiofonesMoldura = $this->upsertLevel($idiofonesFlexao->id, '121', 'Em forma de moldura', 'A lingueta vibra dentro de uma moldura ou quadro.', 3);
        $this->upsertLevel($idiofonesMoldura->id, '121.2', 'Harpa de boca', 'A lingueta repousa dentro de uma moldura em forma de haste ou plaqueta e depende da cavidade bucal do músico como ressoador.', 4);

        // Subníveis de Cordofones
        $cordofonesSimples = $this->upsertLevel($cordofones->id, '31', 'Cordofones simples (cítaras)', 'Consistem apenas em um suporte de corda ou suporte com ressoador destacável.', 2);
        $this->upsertLevel($cordofonesSimples->id, '311', 'Cítaras em barra', 'O suporte da corda tem forma de barra ou arco.', 3);

        $cordofonesCompostos = $this->upsertLevel($cordofones->id, '32', 'Cordofones compostos', 'O suporte da corda e o ressoador são unidos organicamente e não podem ser separados sem destruir o instrumento.', 2);
        $alaudes = $this->upsertLevel($cordofonesCompostos->id, '321', 'Alaúdes', 'O plano das cordas corre paralelo à tampa harmônica.', 3);
        $this->upsertLevel($alaudes->id, '321.322', 'Alaúdes de caixa com braço', 'Caixa de ressonância fechada com braço fixado ao corpo.', 4);

        // Sufixos de exemplo (-)
        HornbostelSachsSuffix::updateOrCreate(
            ['level_id' => $cordofones->id, 'code' => '-71'],
            [
                'name' => 'Friccionado por arco',
                'description' => 'Indica que as cordas são postas a vibrar por meio de arco friccionado.',
            ]
        );

        HornbostelSachsSuffix::updateOrCreate(
            ['level_id' => $cordofones->id, 'code' => '-8'],
            [
                'name' => 'Com teclado',
                'description' => 'Indica acionamento mecânico das cordas por meio de teclado.',
            ]
        );
    }

    private function upsertLevel(?int $parentId, string $code, string $name, string $description, int $depth): HornbostelSachsLevel
    {
        return HornbostelSachsLevel::updateOrCreate(
            ['code' => $code],
            [
                'parent_id' => $parentId,
                'name' => $name,
                'description' => $description,
                'depth' => $depth,
            ]
        );
    }
}
