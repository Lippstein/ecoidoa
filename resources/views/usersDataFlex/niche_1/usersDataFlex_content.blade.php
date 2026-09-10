@extends("layouts.app")
@section('title', 'Usuário - Idoa')
@section("content")
<div class="container">
    <div class="py-2 mb-4 rounded">
        <h4 class="text-center">CENTRAL DO NEAD - {{ $niche->niche }}</h4>
    </div>
    @if (Auth::user()->level >= 5)
        <div class="d-flex justify-content-end gap-2 mb-3">
            <a href="{{ route('usersDataFlex_list.show', $userDataFlex->user_id) }}" class="btn btn-info">Voltar Lista Perfis</a>
        </div>
    @else
        <div class="d-flex justify-content-end gap-2 mb-3">
            <a href="{{ route('users_edit_neejacpdv.show', [$userDataFlex->user_id, $userDataFlex->niche_id]) }}" class="btn btn-warning btn-md fw-bold px-4 me-2">Cadastro</a>
        </div>
    @endif

   
    <div class="row mb-2">
        <div>
            Perfil (ID): <strong> {{ $userDataFlex->id }} </strong> - Habitat_ID: <strong> {{ $userDataFlex->habitat_id }} </strong> - Niche_ID: <strong> {{ $userDataFlex->niche_id }} </strong>
        </div>        
        <div>
            Nome do Usuário: <strong>{{ $user->name }}</strong> - User_ID: <strong> {{ $userDataFlex->user_id }} </strong>
        </div>
        <div>
            Data de Cadastro:<strong>{{ \Carbon\Carbon::parse($userDataFlex->created_at)->format('d/m/Y H:i:s') }}</strong>
            - Data de Atualização:<strong>{{ \Carbon\Carbon::parse($userDataFlex->updated_at)->format('d/m/Y H:i:s') }}</strong>
        </div>
    </div>
    @php
        $data = $userDataFlex->user_profile;
        if (is_string($data)) {
            try { $data = json_decode($data, true); } catch (\Throwable $e) { $data = []; }
        }
        $certificationEFSI = isset($data['certificationEFSI']) ? $data['certificationEFSI'] : 'Certificação-EFSI não cadastrada'; 
        $conclusionCertificationEFSI = isset($data['conclusionCertificationEFSI']) ? $data['conclusionCertificationEFSI'] : 'Cursando'; 
        $contentEFSIviewed = isset($data['contentEFSIviewed']) ? $data['contentEFSIviewed'] : [];
        $ak1EFSIName = isset($data['ak1EFSIName']) ? $data['ak1EFSIName'] : 'Nome AK1 não cadastrado';
        $ak1EFSIDescription = isset($data['ak1EFSIDescription']) ? $data['ak1EFSIDescription'] : 'Descrição AK1 não cadastrada';
        $ak1EFSIResult = isset($data['ak1EFSIResult']) ? $data['ak1EFSIResult'] : 'Resultado AK1 não cadastrado';
        $ak1EFSIConclusion = isset($data['ak1EFSIConclusion']) ? $data['ak1EFSIConclusion'] : 'Conclusão AK1 não cadastrada';
        $ak1EFSIObs = isset($data['ak1EFSIObs']) ? $data['ak1EFSIObs'] : 'Observação AK1 não cadastrada';

        $certificationEFSF = isset($data['certificationEFSF']) ? $data['certificationEFSF'] : 'Certificação-EFSF não cadastrada';
        $conclusionCertificationEFSF = isset($data['conclusionCertificationEFSF']) ? $data['conclusionCertificationEFSF'] : 'Cursando';
        $contentEFSFviewed = isset($data['contentEFSFviewed']) ? $data['contentEFSFviewed'] : [];
        $ak1EFSFName = isset($data['ak1EFSFName']) ? $data['ak1EFSFName'] : 'Nome AK1 não cadastrado';
        $ak1EFSFDescription = isset($data['ak1EFSFDescription']) ? $data['ak1EFSFDescription'] : 'Descrição AK1 não cadastrada';
        $ak1EFSFResult = isset($data['ak1EFSFResult']) ? $data['ak1EFSFResult'] : 'Resultado AK1 não cadastrado';
        $ak1EFSFConclusion = isset($data['ak1EFSFConclusion']) ? $data['ak1EFSFConclusion'] : '';
        $ak1EFSFObs = isset($data['ak1EFSFObs']) ? $data['ak1EFSFObs'] : 'Observação AK1 não cadastrada';
        $ak2EFSFName = isset($data['ak2EFSFName']) ? $data['ak2EFSFName'] : 'Nome AK2 não cadastrado';
        $ak2EFSFDescription = isset($data['ak2EFSFDescription']) ? $data['ak2EFSFDescription'] : 'Descrição AK2 não cadastrada';
        $ak2EFSFResult = isset($data['ak2EFSFResult']) ? $data['ak2EFSFResult'] : 'Resultado AK2 não cadastrado';
        $ak2EFSFConclusion = isset($data['ak2EFSFConclusion']) ? $data['ak2EFSFConclusion'] : '';
        $ak2EFSFObs = isset($data['ak2EFSFObs']) ? $data['ak2EFSFObs'] : 'Observação AK2 não cadastrada';
        $ak3EFSFName = isset($data['ak3EFSFName']) ? $data['ak3EFSFName'] : 'Nome AK3 não cadastrado';
        $ak3EFSFDescription = isset($data['ak3EFSFDescription']) ? $data['ak3EFSFDescription'] : 'Descrição AK3 não cadastrada';
        $ak3EFSFResult = isset($data['ak3EFSFResult']) ? $data['ak3EFSFResult'] : 'Resultado AK3 não cadastrado';        
        $ak3EFSFConclusion = isset($data['ak3EFSFConclusion']) ? $data['ak3EFSFConclusion'] : '';
        $ak3EFSFObs = isset($data['ak3EFSFObs']) ? $data['ak3EFSFObs'] : 'Observação AK3 não cadastrada';
        $ak4EFSFName = isset($data['ak4EFSFName']) ? $data['ak4EFSFName'] : 'Nome AK4 não cadastrado';
        $ak4EFSFDescription = isset($data['ak4EFSFDescription']) ? $data['ak4EFSFDescription'] : 'Descrição AK4 não cadastrada';
        $ak4EFSFResult = isset($data['ak4EFSFResult']) ? $data['ak4EFSFResult'] : 'Resultado AK4 não cadastrado';
        $ak4EFSFConclusion = isset($data['ak4EFSFConclusion']) ? $data['ak4EFSFConclusion'] : '';
        $ak4EFSFObs = isset($data['ak4EFSFObs']) ? $data['ak4EFSFObs'] : 'Observação AK4 não cadastrada';

        $certificationEMAF = isset($data['certificationEMAF']) ? $data['certificationEMAF'] : 'Certificação-EMAF não cadastrada';
        $conclusionCertificationEMAF = isset($data['conclusionCertificationEMAF']) ? $data['conclusionCertificationEMAF'] : 'Cursando';
        $contentEMAFviewed = isset($data['contentEMAFviewed']) ? $data['contentEMAFviewed'] : [];
        $ak1EMAFName = isset($data['ak1EMAFName']) ? $data['ak1EMAFName'] : 'Nome AK1 não cadastrado';
        $ak1EMAFDescription = isset($data['ak1EMAFDescription']) ? $data['ak1EMAFDescription'] : 'Descrição AK1 não cadastrada';
        $ak1EMAFResult = isset($data['ak1EMAFResult']) ? $data['ak1EMAFResult'] : 'Resultado AK1 não cadastrado';
        $ak1EMAFConclusion = isset($data['ak1EMAFConclusion']) ? $data['ak1EMAFConclusion'] : '';
        $ak1EMAFObs = isset($data['ak1EMAFObs']) ? $data['ak1EMAFObs'] : 'Observação AK1 não cadastrada';
        $ak2EMAFName = isset($data['ak2EMAFName']) ? $data['ak2EMAFName'] : 'Nome AK2 não cadastrado';
        $ak2EMAFDescription = isset($data['ak2EMAFDescription']) ? $data['ak2EMAFDescription'] : 'Descrição AK2 não cadastrada';
        $ak2EMAFResult = isset($data['ak2EMAFResult']) ? $data['ak2EMAFResult'] : 'Resultado AK2 não cadastrado ';
        $ak2EMAFConclusion = isset($data['ak2EMAFConclusion']) ? $data['ak2EMAFConclusion'] : '';
        $ak2EMAFObs = isset($data['ak2EMAFObs']) ? $data['ak2EMAFObs'] : 'Observação AK2 não cadastrada';
        $ak3EMAFName = isset($data['ak3EMAFName']) ? $data['ak3EMAFName'] : 'Nome AK3 não cadastrado';
        $ak3EMAFDescription = isset($data['ak3EMAFDescription']) ? $data['ak3EMAFDescription'] : 'Descrição AK3 não cadastrada';
        $ak3EMAFResult = isset($data['ak3EMAFResult']) ? $data['ak3EMAFResult'] : 'Resultado AK3 não cadastrado';        
        $ak3EMAFConclusion = isset($data['ak3EMAFConclusion']) ? $data['ak3EMAFConclusion'] : '';
        $ak3EMAFObs = isset($data['ak3EMAFObs']) ? $data['ak3EMAFObs'] : 'Observação AK3 não cadastrada';
        $ak4EMAFName = isset($data['ak4EMAFName']) ? $data['ak4EMAFName'] : 'Nome AK4 não cadastrado';
        $ak4EMAFDescription = isset($data['ak4EMAFDescription']) ? $data['ak4EMAFDescription'] : 'Descrição AK4 não cadastrada';
        $ak4EMAFResult = isset($data['ak4EMAFResult']) ? $data['ak4EMAFResult'] : 'Resultado AK4 não cadastrado';
        $ak4EMAFConclusion = isset($data['ak4EMAFConclusion']) ? $data['ak4EMAFConclusion'] : '';
        $ak4EMAFObs = isset($data['ak4EMAFObs']) ? $data['ak4EMAFObs'] : 'Observação AK4 não cadastrada';

        $bt_filter = null;
        $dicas = 0;
    @endphp
    <div class="py-2 mb-4 rounded">
        <h4 class="text-center">Dicas da Escola</h4>
        <hr style="margin:8px 0; opacity:.3;">
    </div>
    <div class="row mb-2">
        @if ($dicas == 1)
            @if($conclusionCertificationEFSI == "Cursando" && $ak1EFSIConclusion == "")
                    <p>O estudo de {{ $ak1EFSIName }} do {{ $certificationEFSI }} ainda não concluído.</p>
                    <p>Acesse os conteúdos abaixo, faça os exercícios e venha concluir seus estudos.</p>
                    @php
                        $bt_filter=15;
                        $contentViewed = $contentEFSIviewed;
                    @endphp
            @elseif($conclusionCertificationEFSF == "Cursando" && $ak1EFSFConclusion == "")
                    <p>O estudo de {{ $ak1EFSFName }} do {{ $certificationEFSF }} ainda não concluído.</p>
                    <p>Acesse os conteúdos abaixo, faça os exercícios e venha concluir seus estudos.</p>
                    @php
                        $bt_filter=11;
                        $contentViewed = $contentEFSFviewed;
                    @endphp
            @elseif($conclusionCertificationEFSF == "Cursando" && $ak2EFSFConclusion == "")
                    <p>O estudo de {{ $ak2EFSFName }} do {{ $certificationEFSF }} ainda não concluído.</p>
                    <p>Acesse os conteúdos abaixo, faça os exercícios e venha concluir seus estudos.</p>
                    @php
                        $bt_filter=14;
                        $contentViewed = $contentEFSFviewed;
                    @endphp
            @elseif($conclusionCertificationEFSF == "Cursando" && $ak3EFSFConclusion == "")
                    <p>O estudo de {{ $ak3EFSFName }} do {{ $certificationEFSF }} ainda não concluído.</p>
                    <p>Acesse os conteúdos abaixo, faça os exercícios e venha concluir seus estudos.</p>
                    @php
                        $bt_filter=13;
                        $contentViewed = $contentEFSFviewed;
                        // dd($contentViewed);
                    @endphp
            @elseif($conclusionCertificationEFSF == "Cursando" && $ak4EFSFConclusion == "")
                    <p>O estudo de {{ $ak4EFSFName }} do {{ $certificationEFSF }} ainda não concluído.</p>
                    <p>Acesse os conteúdos abaixo, faça os exercícios e venha concluir seus estudos.</p>
                    @php
                        $bt_filter=12;
                        $contentViewed = $contentEFSFviewed;
                    @endphp
            @elseif($conclusionCertificationEMAF == "Cursando" && $ak1EMAFConclusion == "")
                    <p>O estudo de {{ $ak1EMAFName }} do {{ $certificationEMAF }} ainda não concluído.</p>
                    <p>Acesse os conteúdos abaixo, faça os exercícios e venha concluir seus estudos.</p>
                    @php
                        $bt_filter=16;
                        $contentViewed = $contentEMAFviewed;
                    @endphp
            @elseif($conclusionCertificationEMAF == "Cursando" && $ak2EMAFConclusion == "")
                    <p>O estudo de {{ $ak2EMAFName }} do {{ $certificationEMAF }} ainda não concluído.</p>
                    <p>Acesse os conteúdos abaixo, faça os exercícios e venha concluir seus estudos.</p>
                    @php
                        $bt_filter=17;
                        $contentViewed = $contentEMAFviewed;
                    @endphp
            @elseif($conclusionCertificationEMAF == "Cursando" && $ak3EMAFConclusion == "")
                    <p>O estudo de {{ $ak3EMAFName }} do {{ $certificationEMAF }} ainda não concluído.</p>
                    <p>Acesse os conteúdos abaixo, faça os exercícios e venha concluir seus estudos.</p>
                    @php
                        $bt_filter=18;
                        $contentViewed = $contentEMAFviewed;
                    @endphp
            @elseif($conclusionCertificationEMAF == "Cursando" && $ak4EMAFConclusion == "")
                    <p>O estudo de {{ $ak4EMAFName }} do {{ $certificationEMAF }} ainda não concluído.</p>
                    <p>Acesse os conteúdos abaixo, faça os exercícios e venha concluir seus estudos.</p>
                    @php
                        $bt_filter=19;
                        $contentViewed = $contentEMAFviewed;
                    @endphp
            @endif
        @else
             @if($conclusionCertificationEFSI == "Cursando")
                @php
                    $bt_filter=15;
                    $contentViewed = $contentEFSIviewed;
                    // $contentViewed = array_merge(
                    //     (array) $contentEFSIviewed
                    // );                    
                @endphp
                <p>Área do conhecimento: <strong>{{ $certificationEFSI }}</strong></p>
                <p>Estude os conteúdos abaixo, faça os exercícios e venha concluir seus estudos.</p>

             @elseif($conclusionCertificationEFSF == "Cursando")
                @php
                    $bt_filter=9;
                    $contentViewed = $contentEFSFviewed;
                    // $contentViewed = array_merge(
                    //     (array) $contentEFSFviewed
                    // );
                @endphp
                <p>Área do conhecimento: <strong>{{ $certificationEFSF }}</strong></p>
                <p>Estude os conteúdos abaixo, faça os exercícios e venha concluir seus estudos.</p>
             @elseif($conclusionCertificationEMAF == "Cursando")
                @php
                    $bt_filter=10;
                    $contentViewed = $contentEMAFviewed;
                    // $contentViewed = array_merge(
                    //     (array) $contentEMAFviewed
                    // );
                @endphp
                <p>Área do conhecimento: <strong>{{ $certificationEMAF }}</strong></p>
                <p>Estude os conteúdos abaixo, faça os exercícios e venha concluir seus estudos.</p>

            @endif
        @endif

        @php
            $niche_filter = $userDataFlex->niche_id;
            $tabNiches = \App\Models\Niche::where('id', $userDataFlex->niche_id)->first(); 
            $tabHabitats = \App\Models\Habitat::where('id', $userDataFlex->habitat_id)->first();

            $relations = \App\Models\Relation::where('id_niche', $niche_filter)
                ->orderBy('term_order')
                ->get(['id_term_bt', 'id_term_nt', 'term_order']);

            $children = [];
            foreach ($relations as $relation) {
                $children[$relation->id_term_bt][] = $relation->id_term_nt;
            }

            // dd($children);
            // dd($bt_filter);

            $listarTermosRecursivamente = function ($idTermoBt) use ($children) {
                $termosVisitados = [];
                $percorrerTermos = function ($idTermo) use (&$percorrerTermos, &$termosVisitados, $children) {
                    if (isset($termosVisitados[$idTermo])) {
                        return;
                    }

                    // Marca o termo atual como visitado para evitar loops infinitos.
                    $termosVisitados[$idTermo] = true;
                    foreach ($children[$idTermo] ?? [] as $idTermoNt) {
                        $percorrerTermos($idTermoNt);
                    }
                };

                if ($idTermoBt !== null) {
                    $percorrerTermos($idTermoBt);
                }

                return array_keys($termosVisitados);
            };

            // Aqui usa o $bt_filter para iniciar a listagem recursiva dos termos do conteudo nao concluido.
            // ex. se o bt_filter for 13 (ak3->ciencias nat do ef), ele vai listar recursivamente todos os termos relacionados a esse BT.
            $idsTermosRecursivos = $listarTermosRecursivamente($bt_filter);
            $tabTermsRecursivos = \App\Models\Term::where('id_niche', $niche_filter)
                ->whereIn('id', $idsTermosRecursivos)
                ->get()
                ->keyBy('id');

            $contentViewed = array_map('intval', (array) ($contentViewed ?? []));

            $montarArvoreTermos = function ($idTermoBt, $caminho = []) use (&$montarArvoreTermos, &$listarTermosRecursivamente, $children, $tabTermsRecursivos, $contentViewed) {
                if (isset($caminho[$idTermoBt])) {
                    return '<li>Relação circular detectada.</li>';
                }

                $termoBt = $tabTermsRecursivos->get($idTermoBt);
                if (!$termoBt) {
                    return '';
                }

                $squaredIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-square" viewBox="0 0 16 16">
                <path d="M14 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z"/>
                </svg>';
                $squaredIconFilled = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-square-fill" viewBox="0 0 16 16">
                <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2z"/>
                </svg>';
                $squaredIconHalf = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-square-half" viewBox="0 0 16 16">
                <path d="M8 15V1h6a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1zm6 1a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z"/>
                </svg>';


                $idsDosNts = $listarTermosRecursivamente($termoBt->id);
                $idsDoRamo = array_values(array_unique(array_merge(
                    [(int) $termoBt->id],
                    array_map('intval', $idsDosNts)
                )));
                $idsVisualizados = array_intersect($idsDoRamo, $contentViewed);

                if (count($idsVisualizados) === 0) {
                    $checked = $squaredIcon;
                    $concluded = '0%';
                } elseif (count($idsVisualizados) === count($idsDoRamo)) {
                    $checked = $squaredIconFilled;
                    $concluded = '100%';
                } else {
                    $checked = $squaredIconHalf;
                    $concluded = round(count($idsVisualizados) / count($idsDoRamo) * 100, 0) . '%';
                }
                   
                $caminho[$idTermoBt] = true;
                // Adiciona o termo atual ao caminho para rastrear a hierarquia e evitar loops.
                $html = '<li style="list-style-type: none; padding: 3px; margin: 3px;">' . $checked . ' <strong>' . e($termoBt->term) . '</strong>' . ' (BT: ' . e($termoBt->id) . ' - ' . $concluded . ')';
                $filhos = $children[$idTermoBt] ?? [];

                if ($filhos) {
                    $html .= '<ul>';
                    foreach ($filhos as $idTermoNt) {
                        $html .= $montarArvoreTermos($idTermoNt, $caminho);
                    }
                    $html .= '</ul>';
                }

                return $html . '</li>';
            };

            $arvoreTermos = $bt_filter !== null && $tabTermsRecursivos->has($bt_filter)
                ? '<ul>' . $montarArvoreTermos($bt_filter) . '</ul>'
                : '<p>Nenhum termo relacionado foi encontrado.</p>';
        @endphp

        {!! $arvoreTermos !!}

        @php

            $nameDoBT = $tabHabitats->habitat;
            $tabTerms = \App\Models\Term::where('term', $nameDoBT)
                ->where('id_niche', $niche_filter)
                ->get();

                // dd($tabTerms);

            // if($tabTerms->isEmpty()) {
            //     \App\Models\Term::firstOrCreate(
            //         ['term' => $nameDoBT, 'id_niche' => $userDataFlex->niche_id],
            //         ['definition' => 'Termo Genérico (raiz ou inicial) deste nicho', 'language' => 'pt_BR']
            //     );
            //     // atualizar as variáveis para refletir os termos recém-criados
            //     $tabTerms = \App\Models\Term::where('id_niche', $userDataFlex->niche_id)->get();
            // }
            $idTermBT = null;
            foreach ($tabTerms as $i) {
                if (isset($i->id) && strcasecmp($i->term, $nameDoBT) === 0) {
                    $idTermBT = $i->id;
                    break;
                }
            }

            $nameDoNT = $tabNiches->niche;
            $tabTerms = \App\Models\Term::where('term', $nameDoNT)
                ->where('id_niche', $niche_filter)
                ->get();
            // if($tabTerms->isEmpty()) {
            //     \App\Models\Term::firstOrCreate(
            //     ['term' => $nameDoNT, 'id_niche' => $userDataFlex->niche_id],
            //     ['definition' => 'Primeiro termo específico deste nicho', 'language' => 'pt_BR']
            //     );
            //     // atualizar as variáveis para refletir os termos recém-criados
            //     $tabTerms = \App\Models\Term::where('id_niche', $userDataFlex->niche_id)->get();
            // }
            $idTermNT = null;
            foreach ($tabTerms as $i) {
                if (isset($i->id) && strcasecmp($i->term, $nameDoNT) === 0) {
                    $idTermNT = $i->id;
                    break;
                }
            }

            $bt_filter = $idTermBT;
            $id_term_bt = $idTermBT;
            $id_term_nt = $idTermNT;
            
            // dd($idTermBT, $idTermNT);

            // if($tabRelations->isEmpty()) {
            //     \App\Models\Relation::firstOrCreate(
            //         [
            //             'id_niche' => $niche_filter,
            //             'id_term_bt' => $idTermBT,
            //             'id_term_nt' => $idTermNT,
            //             'id_user' => auth()->id(),
            //         ],
            //         ['term_order' => 1]
            //     );
            //     echo "<script>window.location.href='" . route('tesauro_list.show', ['niche_filter' => $nichefilter, 'bt_filter' => $tabNiches->id]) . "';</script>";
            //     exit;
            // }

            // $nicheLevel para verificar se o usuário tem permissão para alterar o tesauro
            // $nicheLevel = 0;
            // $tabUsersDataFlex = \App\Models\UsersDataFlex::where('niche_level', (int) $niche_filter)
            //     ->where('user_id', (int) auth()->id())
            //     ->first();
            // if ($tabUsersDataFlex) {
            //     $nicheLevel = $tabUsersDataFlex->niche_level ?? 0;
            // }
            // dd($tabUsersDataFlex, $nicheLevel);
            // Função recursiva para listar a árvore
            function listarTermosRecursivos($id_termo_bt, $children, $termsNames, $niche_filter, $bt_filter, $nivel = 0, $nicheLevel) {
                if (!isset($children[$id_termo_bt])) return;
                foreach ($children[$id_termo_bt] as $filho) {
                    $name = isset($termsNames[$filho['id_term_nt']]) ? $termsNames[$filho['id_term_nt']]->term : "(termo não encontrado gggggggg)";
                    $definition = isset($termsNames[$filho['id_term_nt']]) ? $termsNames[$filho['id_term_nt']]->definition : "(definição não encontrada)";
                    $termOrder = $filho['term_order'];
                    $id_termo_nt = $filho['id_term_nt'];
                    $nextOrder = nextTermOrder($id_termo_nt, $children, $termOrder);
                    if ($nicheLevel > 0) {
                        $editUrl = route('term_edit.show', [
                            'niche_filter' => $niche_filter, 
                            'bt_filter' => $bt_filter, 
                                    'id' => $filho['id_term_nt']
                            ]);
                        $docsUrl = route('term_docs.show', [
                            'niche_filter' => $niche_filter, 
                            'bt_filter' => $bt_filter, 
                                    'id' => $filho['id_term_nt']
                            ]);
                        $insTermUrl = route('term_create.show', [
                            'niche_filter' => $niche_filter, 
                            'id_term_bt' => $filho['id_term_nt'], 
                            'name_term_bt' => $name, 
                            'term_order' => $nextOrder, 
                            'bt_filter' => $bt_filter
                            ]);
                        $insNTUrl = route('term_creatent.show', [
                            'niche_filter' => $niche_filter, 
                            'bt_filter' => $bt_filter, 
                            'id_term_bt' => $filho['id_term_nt'], 
                            'name_term_bt' => $name, 
                            'term_order' => $nextOrder
                            ]);
                        $questionsUrl = route('term_questions.create', [
                            'niche_filter' => $niche_filter, 
                            'bt_filter' => $bt_filter, 
                                    'id' => $filho['id_term_nt'],
                            'term_order' => $nextOrder
                            ]);
                        $rateiosUrl = route('term_rateios.create', [
                            'niche_filter' => $niche_filter, 
                            'bt_filter' => $bt_filter, 
                                    'id' => $filho['id_term_nt'],
                            'term_order' => $nextOrder
                            ]);
                        $nameBT = isset($termsNames[$id_termo_bt]) ? $termsNames[$id_termo_bt]->term : "(termo não encontrado hhhhh)";
                        $delNTUrl = route('delete_relation.show', [
                            'niche_filter' => $niche_filter, 
                            'bt_filter' => $bt_filter, 
                            'id_term_bt' => $id_termo_bt, 
                            'name_term_bt' => $nameBT, 
                            'id_term_nt' => $id_termo_nt, 
                            'name_term_nt' => $name
                            ]);
                        $ordenarUrl = route('tesauro.children', [
                            'id_term_bt' => $id_termo_nt,
                            'id_niche' => $niche_filter,
                            'niche_filter' => $niche_filter,
                            'bt_filter' => $bt_filter
                        ]);
                    } else {
                        $editUrl = '#';
                        $docsUrl = '#';
                        $insTermUrl = '#';
                        $insNTUrl = '#';
                        $questionsUrl = '#';
                        $rateiosUrl = '#';
                        $delNTUrl = '#';
                        $ordenarUrl = '#';
                    }
                    // dd($nicheLevel, $editUrl);
                    echo '<div class="accordion-item">';
                    echo '    <h2 class="accordion-header">';
                    echo '        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-'.$id_termo_bt.$filho['id_term_nt'].'" aria-expanded="false" aria-controls="flush-'.$id_termo_bt.$filho['id_term_nt'].'">';
                    echo '            ' . str_repeat('&nbsp;', $nivel*4) . $termOrder . " - " . $nextOrder . " - " . $name . " - ID: " . $filho['id_term_nt'] . '&nbsp;';
                    echo '        </button>';
                    echo '    </h2>';
                    echo '    <div id="flush-'.$id_termo_bt.$filho['id_term_nt'].'" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">';
                    echo '        <div class="accordion-body">';
                    echo '            ' . $definition . '<br>';
                    echo '            <a href="' . $editUrl . '" class="link-opacity-75-hover">Editar</a>';
                    echo '            <a href="' . $insTermUrl . '" class="link-opacity-75-hover">Novo</a>';
                    echo '            <a href="' . $insNTUrl . '" class="link-opacity-75-hover">Incluir (NT)</a>';
                    echo '            <a href="' . $delNTUrl . '" class="link-opacity-75-hover">Excluir (NT)</a>';
                    echo '            <a href="' . $ordenarUrl . '" class="link-opacity-75-hover">Ordenar</a>';
                    if ($niche_filter == 1 || $niche_filter == 2) {
                        echo '            <a href="' . $questionsUrl . '" class="link-opacity-75-hover">Questões</a>';
                    } elseif ($niche_filter == 3 || $niche_filter == 4) {
                        echo '            <a href="' . $rateiosUrl . '" class="link-opacity-75-hover">Rateios</a>';
                    }
                    echo '            <a href="' . $docsUrl . '" class="link-opacity-75-hover">Documentos</a>';
                    echo '        </div>';
                    echo '    </div>';
                    echo '</div>';
                    listarTermosRecursivos($filho['id_term_nt'], $children, $termsNames, $niche_filter, $bt_filter, $nivel+1, $nicheLevel);
                }
            }

            echo '<div class="accordion accordion-flush" id="accordionFlushExample">';
                // Supondo que $niche_filter seja o termo raiz:
                $primeiroTermoBt = array_key_first($children);
                if ($bt_filter !== null or $bt_filter !== 0) {
                    $primeiroTermoBt = $bt_filter;
                }
                if ($primeiroTermoBt !== null) {
                    // listarTermosRecursivos($primeiroTermoBt, $children, $termsNames, $niche_filter, $bt_filter, 1, $nicheLevel);
                } else {
                    echo 'Nenhum termo encontrado.';
                }
            echo '</div>';


        @endphp











        <div class="row mb-2">
        <table border="1" style="width: 100%; border-collapse: collapse;">
            <thead
                <tr>
                    <th colspan="3" class="text-center bg-info text-white">Certificação</th>
                    <th colspan="1" class="text-center bg-info text-white">Conclusão</th>
                </tr>
                <tr>
                    <td colspan="3" style="padding: 8px;"><strong>{{ $certificationEFSI }}</strong></td>
                    <td colspan="1" style="padding: 8px; text-align: right;">{{ $conclusionCertificationEFSI }}
                       <a href="{{ route('pdf.boletim', ['id' => $userDataFlex->id, 'nivelEnsino' => 'EFSI']) }}" target="_blank" class="btn btn-warning">Boletim</a>
                        @if($conclusionCertificationEFSI != "Cursando")
                            <a href="{{ route('pdf.historico', ['id' => $userDataFlex->id, 'nivelEnsino' => 'EFSI']) }}" target="_blank" class="btn btn-warning">Histórico</a>
                        @else
                            <a href="{{ route('pdf.historico', ['id' => $userDataFlex->id, 'nivelEnsino' => 'EFSI']) }}" target="_blank" class="btn btn-warning">Histórico Parcial</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th colspan="4" class="text-center bg-info text-white">Áreas do Conhecimento</th>
                </tr>
                <tr>
                    <th>Área</th>
                    <th>Resultado</th>
                    <th>Conclusão</th>
                    <th>Observação</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 8px;"><strong>{{ $ak1EFSIName}}</strong><BR><small>{{ $ak1EFSIDescription }}</small></td>
                    <td style="padding: 8px;">{{ $ak1EFSIResult }}</td>
                    <td style="padding: 8px;">{{ $ak1EFSIConclusion }}</td>
                    <td style="padding: 8px;"><small>{{ $ak1EFSIObs }}</small></td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <div class="row mb-2">
        <table border="1" style="width: 100%; border-collapse: collapse;">
            <thead
                <tr>
                    <th colspan="3" class="text-center bg-primary text-white">Certificação</th>
                    <th colspan="1" class="text-center bg-primary text-white">Conclusão</th>
                </tr>
                <tr>
                    <td colspan="2" style="padding: 8px;"><strong>{{ $certificationEFSF }}</strong></td>
                    <td colspan="21" style="padding: 8px; text-align: right;">{{ $conclusionCertificationEFSF }}
                        <a href="{{ route('pdf.boletim', ['id' => $userDataFlex->id, 'nivelEnsino' => 'EFSF']) }}" target="_blank" class="btn btn-warning">Boletim</a>
                        @if($conclusionCertificationEFSF != "Cursando")
                            <a href="{{ route('pdf.historico', ['id' => $userDataFlex->id, 'nivelEnsino' => 'EFSF']) }}" target="_blank" class="btn btn-warning">Histórico</a>
                        @else
                            <a href="{{ route('pdf.historico', ['id' => $userDataFlex->id, 'nivelEnsino' => 'EFSF']) }}" target="_blank" class="btn btn-warning">Histórico Parcial</a>
                        @endif 
                    </td>
                </tr>
                <tr>
                    <th colspan="4" class="text-center bg-primary text-white">Áreas do Conhecimento</th>
                </tr>
                <tr>
                    <th>Área</th>
                    <th>Resultado</th>
                    <th>Conclusão</th>
                    <th>Observação</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 8px;"><strong>{{ $ak1EFSFName}}</strong><BR><small>{{ $ak1EFSFDescription }}</small></td>
                    <td style="padding: 8px;">{{ $ak1EFSFResult }}</td>
                    <td style="padding: 8px;">{{ $ak1EFSFConclusion }}</td>
                    <td style="padding: 8px;"><small>{{ $ak1EFSFObs }}</small></td>
                </tr>
                <tr>
                    <td style="padding: 8px;"><strong>{{ $ak2EFSFName }}</strong><BR><small>{{ $ak2EFSFDescription }}</small></td>
                    <td style="padding: 8px;">{{ $ak2EFSFResult }}</td>
                    <td style="padding: 8px;">{{ $ak2EFSFConclusion }}</td>
                    <td style="padding: 8px;"><small>{{ $ak2EFSFObs }}</small></td>
                </tr>
                <tr>
                    <td style="padding: 8px;"><strong>{{ $ak3EFSFName }}</strong><BR><small>{{ $ak3EFSFDescription }}</small></td>
                    <td style="padding: 8px;">{{ $ak3EFSFResult }}</td>
                    <td style="padding: 8px;">{{ $ak3EFSFConclusion }}</td>
                    <td style="padding: 8px;"><small>{{ $ak3EFSFObs }}</small></td>
                </tr>
                <tr>
                    <td style="padding: 8px;"><strong>{{ $ak4EFSFName }}</strong><BR><small>{{ $ak4EFSFDescription }}</small></td>
                    <td style="padding: 8px;">{{ $ak4EFSFResult }}</td>
                    <td style="padding: 8px;">{{ $ak4EFSFConclusion }}</td>
                    <td style="padding: 8px;"><small>{{ $ak4EFSFObs }}</small></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="row mb-2">
        <table border="1" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th colspan="3" class="text-center bg-success text-white">Certificação</th>
                    <th colspan="1" class="text-center bg-success text-white">Conclusão</th>
                </tr>
                <tr>
                    <td colspan="2" style="padding: 8px;"><strong>{{ $certificationEMAF }}</strong></td>
                    <td colspan="2" style="padding: 8px; text-align: right;">{{ $conclusionCertificationEMAF }}
                        <a href="{{ route('pdf.boletim', ['id' => $userDataFlex->id, 'nivelEnsino' => 'EMAF']) }}" target="_blank" class="btn btn-warning">Boletim</a>
'                        @if($conclusionCertificationEMAF != "Cursando")
                            <a href="{{ route('pdf.historico', ['id' => $userDataFlex->id, 'nivelEnsino' => 'EMAF']) }}" target="_blank" class="btn btn-warning">Histórico</a>
                        @else
                            <a href="{{ route('pdf.historico', ['id' => $userDataFlex->id, 'nivelEnsino' => 'EMAF']) }}" target="_blank" class="btn btn-warning">Histórico Parcial</a>
                        @endif
'                    </td>
                </tr>
                <tr>
                    <th colspan="4" class="text-center bg-success text-white">Áreas do Conhecimento</th>
                </tr>
                <tr>
                    <th>Área</th>
                    <th>Resultado</th>
                    <th>Conclusão</th>
                    <th>Observação</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 8px;"><strong>{{ $ak1EMAFName}}</strong><BR><small>{{ $ak1EMAFDescription }}</small></td>
                    <td style="padding: 8px;">{{ $ak1EMAFResult }}</td>
                    <td style="padding: 8px;">{{ $ak1EMAFConclusion }}</td>
                    <td style="padding: 8px;"><small>{{ $ak1EMAFObs }}</small></td>
                </tr>
                <tr>
                    <td style="padding: 8px;"><strong>{{ $ak2EMAFName }}</strong><BR><small>{{ $ak2EMAFDescription }}</small></td>
                    <td style="padding: 8px;">{{ $ak2EMAFResult }}</td>
                    <td style="padding: 8px;">{{ $ak2EMAFConclusion }}</td>
                    <td style="padding: 8px;"><small>{{ $ak2EMAFObs }}</small></td>
                </tr>
                <tr>
                    <td style="padding: 8px;"><strong>{{ $ak3EMAFName }}</strong><BR><small>{{ $ak3EMAFDescription }}</small></td>
                    <td style="padding: 8px;">{{ $ak3EMAFResult }}</td>
                    <td style="padding: 8px;">{{ $ak3EMAFConclusion }}</td>
                    <td style="padding: 8px;"><small>{{ $ak3EMAFObs }}</small></td>
                </tr>
                <tr>
                    <td style="padding: 8px;"><strong>{{ $ak4EMAFName }}</strong><BR><small>{{ $ak4EMAFDescription }}</small></td>
                    <td style="padding: 8px;">{{ $ak4EMAFResult }}</td>
                    <td style="padding: 8px;">{{ $ak4EMAFConclusion }}</td>
                    <td style="padding: 8px;"><small>{{ $ak4EMAFObs }}</small></td>
                </tr>
            </tbody>
        </table>

    </div>
    @if (Auth::user()->level >= 5)
        <div class="d-flex justify-content-end gap-2 mb-3">
            <a href="{{ route('usersDataFlex_list.show', $userDataFlex->user_id) }}" class="btn btn-info">Voltar Lista Perfis</a>
        </div>
    @else
        <div class="d-flex justify-content-end gap-2 mb-3">
            <a href="{{ route('users_edit_neejacpdv.show', [$userDataFlex->user_id, $userDataFlex->niche_id]) }}" class="btn btn-warning btn-md fw-bold px-4 me-2">Cadastro</a>
        </div>
    @endif
</div>
@endsection