<x-app-layout :title="$proposal->title">
    <div class="dashboard-layout">
        @include('layouts.app-sidebar')
        <div class="vox-main">
            @include('layouts.app-topbar')

            <main class="vox-workspace">
                @if(session('success'))
                    <div class="auth-status">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="form-errors">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @php
                    $forVotes = $proposal->votes->where('choice', 'for')->count();
                    $againstVotes = $proposal->votes->where('choice', 'against')->count();
                    $totalVotes = $forVotes + $againstVotes;
                    $approval = $totalVotes ? round(($forVotes / $totalVotes) * 100) : 0;
                    $myVote = $proposal->votes->firstWhere('user_id', auth()->id());
                @endphp

                <section class="vox-page-head">
                    <div>
                        <span class="vox-eyebrow">{{ $proposal->category?->name ?? 'Comunidade' }}</span>
                        <h1>{{ $proposal->title }}</h1>
                        <p>{{ $proposal->anonymous ? 'Autor protegido pela comunidade' : 'Publicado por ' . ($proposal->author?->name ?? 'Comunidade') }}</p>
                        <p class="proposal-publication-time">Publicado em {{ $proposal->created_at->format('d/m/Y') }} às {{ $proposal->created_at->format('H:i') }}</p>
                    </div>
                    <div class="proposal-follow-controls">
                        <span class="vox-status">{{ str_replace('_', ' ', $proposal->status) }}</span>
                        @if($isFollowing)
                            <form method="POST" action="{{ route('proposals.unfollow', $proposal) }}">
                                @csrf
                                @method('DELETE')
                                <button class="vox-button-secondary" type="submit">Deixar de acompanhar · {{ $proposal->followers_count }}</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('proposals.follow', $proposal) }}">
                                @csrf
                                <button class="vox-button-primary" type="submit">Acompanhar · {{ $proposal->followers_count }}</button>
                            </form>
                        @endif
                    </div>
                </section>

                @if($proposal->image && Storage::disk('public')->exists($proposal->image))
                    <img class="proposal-image vox-card" src="{{ Storage::url($proposal->image) }}" alt="Imagem da proposta">
                @endif

                <section class="vox-proposal-grid">
                    <article class="vox-card proposal-detail panel">
                        <div class="proposal-detail-section">
                            <span class="vox-eyebrow">Descrição</span>
                            <p>{{ $proposal->description }}</p>
                        </div>
                        <div class="proposal-detail-section">
                            <span class="vox-eyebrow">Justificativa</span>
                            <p>{{ $proposal->justification }}</p>
                        </div>
                        <div class="proposal-detail-section">
                            <span class="vox-eyebrow">Benefícios esperados</span>
                            <p>{{ $proposal->expected_benefits }}</p>
                        </div>
                    </article>

                    <aside class="vox-card vote-box">
                        <div class="vox-card-head">
                            <div><h2>Votação</h2><p>{{ $totalVotes }} votos no total</p></div>
                        </div>
                        <div class="vote-counts">
                            <span><strong>{{ $forVotes }}</strong> favoráveis</span>
                            <span><strong>{{ $againstVotes }}</strong> contrários</span>
                        </div>
                        <div class="approval-bar"><span style="width: {{ $approval }}%"></span></div>
                        <strong>{{ $approval }}% de aprovação</strong>

                        @if($proposal->status === 'in_voting' && $proposal->voting_ends_at && now()->lte($proposal->voting_ends_at))
                            <form method="POST" action="{{ route('proposals.vote', $proposal) }}" class="vote-actions">
                                @csrf
                                <button name="choice" value="for" class="button button-primary" type="submit">Voto favorável</button>
                                <button name="choice" value="against" class="button button-ghost" type="submit">Voto contrário</button>
                            </form>

                            @if($myVote)
                                <form method="POST" action="{{ route('proposals.vote.destroy', $proposal) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="remove-vote" type="submit">Remover meu voto</button>
                                </form>
                            @endif
                        @else
                            <p class="closed-vote">A votação não está aberta no momento.</p>
                        @endif
                    </aside>
                </section>

                <section class="vox-card comments-section">
                    <div class="vox-card-head">
                        <div><h2>Discussão</h2><p>Comentários da comunidade</p></div>
                    </div>

                    <form method="POST" action="{{ route('comments.store', $proposal) }}" class="comment-form">
                        @csrf
                        <textarea name="body" minlength="2" maxlength="2000" required placeholder="Contribua com a discussão..."></textarea>
                        <button class="button button-primary" type="submit">Comentar</button>
                    </form>

                    @foreach($proposal->comments->where('parent_id', null)->where('hidden', false) as $comment)
                        <article class="comment">
                            <div class="comment-author">
                                <strong>{{ $comment->author?->name }}</strong>
                                <span>{{ $comment->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <p>{{ $comment->body }}</p>

                            <div class="comment-actions">
                                <form method="POST" action="{{ route('comments.store', $proposal) }}" class="reply-form">
                                    @csrf
                                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                    <input name="body" minlength="2" maxlength="2000" required placeholder="Responder...">
                                    <button type="submit">Responder</button>
                                </form>

                                @if($comment->user_id === auth()->id() || in_array(auth()->user()->role, ['moderator', 'admin']))
                                    <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit">Excluir</button>
                                    </form>
                                @endif

                                @if(in_array(auth()->user()->role, ['moderator', 'admin']))
                                    <form method="POST" action="{{ route('comments.hide', $comment) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit">Ocultar</button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('comments.report', $comment) }}">
                                    @csrf
                                    <input type="hidden" name="reason" value="Conteúdo inadequado">
                                    <button type="submit">Denunciar</button>
                                </form>
                            </div>

                            @foreach($comment->replies->where('hidden', false) as $reply)
                                <div class="comment reply">
                                    <strong>{{ $reply->author?->name }}</strong>
                                    <span>{{ $reply->created_at->format('d/m/Y H:i') }}</span>
                                    <p>{{ $reply->body }}</p>
                                </div>
                            @endforeach
                        </article>
                    @endforeach
                </section>

                <section class="vox-card proposal-history">
                    <div class="vox-card-head">
                        <div><h2>Histórico</h2><p>Atualizações da proposta</p></div>
                    </div>
                    @forelse($proposal->statusHistories as $history)
                        <div class="history-row">
                            <strong>{{ str_replace('_', ' ', $history->to_status) }}</strong>
                            <span>{{ $history->created_at->format('d/m/Y H:i') }}</span>
                            <p>{{ $history->note }}</p>
                        </div>
                    @empty
                        <p>Nenhuma atualização registrada.</p>
                    @endforelse
                </section>

                @can('update', $proposal)
                    <div class="form-actions">
                        <a class="button button-ghost" href="{{ route('proposals.edit', $proposal) }}">Editar proposta</a>
                    </div>
                @endcan
            </main>
        </div>
    </div>
</x-app-layout>
