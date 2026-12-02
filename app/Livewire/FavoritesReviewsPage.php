<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Dish;
use App\Models\DishFavorite;
use App\Models\DishReview;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('CARDAPIO • Comidas Favoritas & Avaliação de Pratos')]
class FavoritesReviewsPage extends Component
{
    // Modo de visualização (Admin pode alternar entre analytics e prévia de cliente)
    public string $viewMode = 'analytics'; // 'analytics' | 'client'

    // ==========================================
    // ESTADO DO CLIENTE: FAVORITOS & AVALIAÇÕES
    // ==========================================
    public string $clientSection = 'all'; // 'all' | 'favorites' | 'my_reviews'
    public ?int $selectedCategoryId = null;
    public string $searchDish = '';

    // Modal / Formulário de Avaliação do Cliente
    public ?int $reviewingDishId = null;
    public ?int $editingReviewId = null;
    public int $rating = 5;
    public string $comment = '';

    // ==========================================
    // ESTADO DO ADMIN & COZINHA: FILTROS & GRÁFICOS
    // ==========================================
    // O usuário escolhe qual filtro vai usar:
    // 'none' (Todos), 'date' (Por Data), 'year' (Por Ano), 'hour' (Por Hora), 'custom' (Combinar filtros)
    public string $filterType = 'none';
    public string $filterDate = '';
    public int $filterYear = 2026;
    public int $filterHour = 19;

    // Quando filterType === 'custom', o usuário marca quais filtros deseja combinar
    public bool $useDateFilter = false;
    public bool $useYearFilter = true;
    public bool $useHourFilter = true;

    // Configurações visuais do gráfico
    public string $chartMetric = 'favorites'; // 'favorites' | 'reviews' | 'combined'
    public string $chartStyle = 'bars'; // 'bars' | 'columns' | 'donut'

    public function mount(): void
    {
        $user = Auth::user();
        if (!$user) {
            $this->redirect(route('home'), navigate: true);
            return;
        }

        if ($user->isWaiter()) {
            session()->flash('toast', [
                'type' => 'warning',
                'title' => 'Acesso restrito',
                'message' => 'A página de Favoritos & Avaliações é destinada aos perfis Cliente, Cozinha e Administrador.',
            ]);
            $this->redirect(route('painel'), navigate: true);
            return;
        }

        $now = now();
        $this->filterDate = $now->format('Y-m-d');
        $this->filterYear = (int) $now->format('Y');
        $this->filterHour = (int) $now->format('H');

        $this->viewMode = ($user->isAdmin() || $user->isKitchen()) ? 'analytics' : 'client';
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        session()->flash('toast', [
            'type' => 'info',
            'title' => 'Sessão encerrada',
            'message' => 'Você saiu da sua conta com segurança.',
        ]);

        return $this->redirect(route('home'), navigate: true);
    }

    public function setViewMode(string $mode): void
    {
        $user = Auth::user();
        if ($mode === 'analytics' && !$user->isAdmin() && !$user->isKitchen()) {
            return;
        }
        if ($mode === 'client' && $user->isKitchen()) {
            return;
        }
        $this->viewMode = $mode;
    }

    public function selectFilterType(string $type): void
    {
        if (!in_array($type, ['none', 'date', 'year', 'hour', 'custom'], true)) {
            return;
        }
        $this->filterType = $type;

        if ($type === 'custom' && !$this->useDateFilter && !$this->useYearFilter && !$this->useHourFilter) {
            $this->useYearFilter = true;
            $this->useHourFilter = true;
        }
    }

    public function resetFilters(): void
    {
        $now = now();
        $this->filterType = 'none';
        $this->filterDate = $now->format('Y-m-d');
        $this->filterYear = (int) $now->format('Y');
        $this->filterHour = (int) $now->format('H');
        $this->useDateFilter = false;
        $this->useYearFilter = false;
        $this->useHourFilter = false;

        $this->dispatch('toast', [
            'type' => 'info',
            'title' => 'Filtros limpos',
            'message' => 'Exibindo todos os favoritos e avaliações registrados.',
        ]);
    }

    // =========================================================================
    // AÇÕES DO CLIENTE: FAVORITAR COMIDA E AVALIAR PRATO
    // =========================================================================

    public function toggleFavorite(int $dishId): void
    {
        $user = Auth::user();
        $dish = Dish::findOrFail($dishId);

        $existing = DishFavorite::where('user_id', $user->id)
            ->where('dish_id', $dish->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $this->dispatch('toast', [
                'type' => 'info',
                'title' => 'Removido dos favoritos',
                'message' => "{$dish->name} foi removido da sua lista de comidas favoritas.",
            ]);
        } else {
            DishFavorite::create([
                'user_id' => $user->id,
                'dish_id' => $dish->id,
            ]);
            $this->dispatch('toast', [
                'type' => 'success',
                'title' => 'Adicionado aos Favoritos!',
                'message' => "{$dish->name} agora está salvo nas suas comidas favoritas.",
            ]);
        }
    }

    public function openReviewModal(int $dishId): void
    {
        $dish = Dish::findOrFail($dishId);
        $this->reviewingDishId = $dish->id;
        $this->editingReviewId = null;
        $this->rating = 5;
        $this->comment = '';
        $this->resetValidation();
    }

    public function editMyReview(int $reviewId): void
    {
        $review = DishReview::where('user_id', Auth::id())->findOrFail($reviewId);
        $this->reviewingDishId = $review->dish_id;
        $this->editingReviewId = $review->id;
        $this->rating = (int) $review->rating;
        $this->comment = (string) $review->comment;
        $this->resetValidation();
    }

    public function closeReviewModal(): void
    {
        $this->reviewingDishId = null;
        $this->editingReviewId = null;
        $this->rating = 5;
        $this->comment = '';
        $this->resetValidation();
    }

    public function setStarRating(int $stars): void
    {
        $this->rating = max(1, min(5, $stars));
    }

    public function saveReview(): void
    {
        $this->validate([
            'reviewingDishId' => 'required|exists:dishes,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:600',
        ], [
            'rating.required' => 'Escolha uma nota de 1 a 5 estrelas.',
            'comment.max' => 'O comentário pode ter no máximo 600 caracteres.',
        ]);

        $user = Auth::user();
        $dish = Dish::findOrFail($this->reviewingDishId);

        if ($this->editingReviewId) {
            $review = DishReview::where('user_id', $user->id)->findOrFail($this->editingReviewId);
            $review->update([
                'rating' => $this->rating,
                'comment' => trim($this->comment) ?: null,
            ]);

            $this->dispatch('toast', [
                'type' => 'success',
                'title' => 'Avaliação atualizada!',
                'message' => "Sua nota de {$this->rating} estrela(s) para {$dish->name} foi atualizada.",
            ]);
        } else {
            DishReview::create([
                'user_id' => $user->id,
                'dish_id' => $dish->id,
                'rating' => $this->rating,
                'comment' => trim($this->comment) ?: null,
            ]);

            $this->dispatch('toast', [
                'type' => 'success',
                'title' => 'Avaliação enviada com sucesso!',
                'message' => "Obrigado por avaliar {$dish->name} com {$this->rating} estrela(s)!",
            ]);
        }

        $this->closeReviewModal();
    }

    public function deleteMyReview(int $reviewId): void
    {
        $review = DishReview::where('user_id', Auth::id())->with('dish')->findOrFail($reviewId);
        $dishName = $review->dish->name ?? 'Prato';
        $review->delete();

        $this->dispatch('toast', [
            'type' => 'info',
            'title' => 'Avaliação excluída',
            'message' => "Sua avaliação de {$dishName} foi removida.",
        ]);
    }

    // =========================================================================
    // MOTOR DE FILTRAGEM POR DATA, ANO E HORA (COMPATÍVEL SQLITE & MYSQL)
    // =========================================================================

    private function applySelectedFilters(Builder $query): Builder
    {
        $applyDate = $this->filterType === 'date' || ($this->filterType === 'custom' && $this->useDateFilter);
        $applyYear = $this->filterType === 'year' || ($this->filterType === 'custom' && $this->useYearFilter);
        $applyHour = $this->filterType === 'hour' || ($this->filterType === 'custom' && $this->useHourFilter);

        if ($applyDate && trim($this->filterDate) !== '') {
            $query->whereDate('created_at', $this->filterDate);
        }

        if ($applyYear && $this->filterYear > 1990) {
            $query->whereYear('created_at', (string) $this->filterYear);
        }

        if ($applyHour && $this->filterHour >= 0 && $this->filterHour <= 23) {
            $driver = DB::connection()->getDriverName();
            if ($driver === 'sqlite') {
                $query->whereRaw("CAST(strftime('%H', created_at) AS INTEGER) = ?", [$this->filterHour]);
            } else {
                $query->whereRaw('HOUR(created_at) = ?', [$this->filterHour]);
            }
        }

        return $query;
    }

    private function buildActiveFilterLabel(): string
    {
        $parts = [];

        $applyDate = $this->filterType === 'date' || ($this->filterType === 'custom' && $this->useDateFilter);
        $applyYear = $this->filterType === 'year' || ($this->filterType === 'custom' && $this->useYearFilter);
        $applyHour = $this->filterType === 'hour' || ($this->filterType === 'custom' && $this->useHourFilter);

        if ($applyDate && $this->filterDate) {
            $formattedDate = \Carbon\Carbon::parse($this->filterDate)->format('d/m/Y');
            $parts[] = "Data: {$formattedDate}";
        }
        if ($applyYear) {
            $parts[] = "Ano: {$this->filterYear}";
        }
        if ($applyHour) {
            $h = str_pad((string) $this->filterHour, 2, '0', STR_PAD_LEFT);
            $parts[] = "Hora: {$h}:00 às {$h}:59";
        }

        return empty($parts) ? 'Todos os períodos (Sem filtro ativo)' : implode(' • ', $parts);
    }

    public function render()
    {
        $user = Auth::user();
        $myReservedTable = DiningTable::where('reserved_by_user_id', $user->id)->first();
        $categories = Category::withCount('dishes')->get();

        // IDs favoritos do usuário logado
        $myFavoriteDishIds = DishFavorite::where('user_id', $user->id)
            ->pluck('dish_id')
            ->all();

        // Avaliações feitas pelo usuário logado
        $myReviews = DishReview::with('dish.category')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        // Listagem de pratos para visão do cliente
        $clientDishesQuery = Dish::with('category')
            ->withCount(['favorites', 'reviews'])
            ->withAvg('reviews', 'rating')
            ->when($this->selectedCategoryId, fn ($q) => $q->where('category_id', $this->selectedCategoryId))
            ->when(trim($this->searchDish) !== '', fn ($q) => $q->where(function ($sub) {
                $term = '%' . trim($this->searchDish) . '%';
                $sub->where('name', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('tags', 'like', $term);
            }))
            ->when($this->clientSection === 'favorites', fn ($q) => $q->whereIn('id', $myFavoriteDishIds ?: [0]))
            ->latest();

        $clientDishes = $clientDishesQuery->get();
        $reviewingDish = $this->reviewingDishId ? Dish::with('category')->find($this->reviewingDishId) : null;

        // =====================================================================
        // DADOS ANALÍTICOS & GRÁFICOS (PARA ADMIN E COZINHA COM FILTROS ATIVOS)
        // =====================================================================
        $filteredFavorites = $this->applySelectedFilters(DishFavorite::query())->get();
        $filteredReviews = $this->applySelectedFilters(DishReview::with(['user', 'dish.category']))->latest()->get();

        $totalFavorites = $filteredFavorites->count();
        $totalReviews = $filteredReviews->count();
        $totalCombined = $totalFavorites + $totalReviews;
        $overallAvgRating = $totalReviews > 0 ? round((float) $filteredReviews->avg('rating'), 2) : 0.0;

        $favCountByDish = $filteredFavorites->groupBy('dish_id')->map->count();
        $reviewsByDish = $filteredReviews->groupBy('dish_id');

        $palette = [
            '#006241', // sb-green
            '#00A862', // sb-emerald
            '#CBA258', // sb-gold
            '#EA580C', // orange-600
            '#0284C7', // sky-600
            '#7C3AED', // violet-600
            '#E11D48', // rose-600
            '#0D9488', // teal-600
            '#4F46E5', // indigo-600
            '#65A30D', // lime-600
        ];

        $allDishes = Dish::with('category')->orderBy('name')->get();

        $dishStats = $allDishes->values()->map(function (Dish $dish, int $idx) use (
            $favCountByDish,
            $reviewsByDish,
            $totalFavorites,
            $totalReviews,
            $totalCombined,
            $palette
        ) {
            $favQty = (int) ($favCountByDish[$dish->id] ?? 0);
            $dishReviews = $reviewsByDish->get($dish->id, collect());
            $revQty = $dishReviews->count();
            $combQty = $favQty + $revQty;
            $avgStars = $revQty > 0 ? round((float) $dishReviews->avg('rating'), 1) : 0.0;

            $favPct = $totalFavorites > 0 ? round(($favQty / $totalFavorites) * 100, 1) : 0.0;
            $revPct = $totalReviews > 0 ? round(($revQty / $totalReviews) * 100, 1) : 0.0;
            $combPct = $totalCombined > 0 ? round(($combQty / $totalCombined) * 100, 1) : 0.0;

            $metricQty = match ($this->chartMetric) {
                'reviews' => $revQty,
                'combined' => $combQty,
                default => $favQty,
            };

            $metricPct = match ($this->chartMetric) {
                'reviews' => $revPct,
                'combined' => $combPct,
                default => $favPct,
            };

            return [
                'id' => $dish->id,
                'name' => $dish->name,
                'category' => $dish->category->name ?? 'Menu',
                'image_url' => $dish->image_url,
                'price' => (float) $dish->price,
                'favorites_qty' => $favQty,
                'favorites_pct' => $favPct,
                'reviews_qty' => $revQty,
                'reviews_pct' => $revPct,
                'combined_qty' => $combQty,
                'combined_pct' => $combPct,
                'avg_rating' => $avgStars,
                'metric_qty' => $metricQty,
                'metric_pct' => $metricPct,
                'color' => $palette[$idx % count($palette)],
            ];
        })->sortByDesc('metric_qty')->values();

        // Segmentos proporcionais para o Gráfico de Rosca (SVG Donut)
        $donutSegments = [];
        $cumulativePct = 0.0;
        $metricTotal = match ($this->chartMetric) {
            'reviews' => $totalReviews,
            'combined' => $totalCombined,
            default => $totalFavorites,
        };

        if ($metricTotal > 0) {
            foreach ($dishStats as $stat) {
                if ($stat['metric_qty'] <= 0) {
                    continue;
                }
                $exactPct = ($stat['metric_qty'] / $metricTotal) * 100;
                $donutSegments[] = [
                    'name' => $stat['name'],
                    'qty' => $stat['metric_qty'],
                    'pct' => round($exactPct, 1),
                    'dash' => round($exactPct, 3) . ' ' . round(max(0, 100 - $exactPct), 3),
                    'offset' => round(25 - $cumulativePct, 3),
                    'color' => $stat['color'],
                ];
                $cumulativePct += $exactPct;
            }
        }

        // Distribuição por estrelas (1 a 5)
        $starBreakdown = collect([5, 4, 3, 2, 1])->map(function (int $star) use ($filteredReviews, $totalReviews) {
            $qty = $filteredReviews->where('rating', $star)->count();
            $pct = $totalReviews > 0 ? round(($qty / $totalReviews) * 100, 1) : 0.0;
            return [
                'star' => $star,
                'qty' => $qty,
                'pct' => $pct,
            ];
        });

        // Anos disponíveis para o seletor de Ano
        $currentYear = (int) now()->format('Y');
        $availableYears = collect(range($currentYear, $currentYear - 4))->values();

        return view('livewire.favorites-reviews-page', [
            'user' => $user,
            'myReservedTable' => $myReservedTable,
            'categories' => $categories,
            'clientDishes' => $clientDishes,
            'myFavoriteDishIds' => $myFavoriteDishIds,
            'myFavoritesCount' => count($myFavoriteDishIds),
            'myReviews' => $myReviews,
            'reviewingDish' => $reviewingDish,
            'dishStats' => $dishStats,
            'donutSegments' => $donutSegments,
            'starBreakdown' => $starBreakdown,
            'filteredReviews' => $filteredReviews,
            'totalFavorites' => $totalFavorites,
            'totalReviews' => $totalReviews,
            'totalCombined' => $totalCombined,
            'metricTotal' => $metricTotal,
            'overallAvgRating' => $overallAvgRating,
            'activeFilterLabel' => $this->buildActiveFilterLabel(),
            'availableYears' => $availableYears,
        ]);
    }
}
