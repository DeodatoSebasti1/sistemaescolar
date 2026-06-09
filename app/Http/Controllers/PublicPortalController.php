<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PublicPortalController extends Controller
{
    public function __invoke(): View
    {
        $announcements = $this->announcementCards();
        $news = $this->newsCards();

        return view('welcome', [
            'pageTitle' => 'Portal Institucional',
            'slides' => $this->slides(),
            'announcements' => $announcements->take(3),
            'hasMoreAnnouncements' => $announcements->count() > 3,
            'news' => $news->take(3),
            'hasMoreNews' => $news->count() > 3,
            'highlights' => $this->highlights(),
            'currentYear' => Carbon::now()->year,
        ]);
    }

    public function courses(): View
    {
        return view('public.courses', [
            'pageTitle' => 'Cursos',
            'courses' => $this->coursesCollection(),
            'currentYear' => Carbon::now()->year,
        ]);
    }

    public function announcements(): View
    {
        return view('public.announcements', [
            'pageTitle' => 'Comunicados',
            'announcements' => $this->announcementCards(),
            'currentYear' => Carbon::now()->year,
        ]);
    }

    public function news(): View
    {
        return view('public.news', [
            'pageTitle' => 'Notícias',
            'news' => $this->newsCards(),
            'currentYear' => Carbon::now()->year,
        ]);
    }

    public function contact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Log::info('Public contact form submission', $data);

        return redirect()->to(route('home').'#contactos')->with('contact_status', 'Mensagem enviada com sucesso. A secretaria irá responder assim que possível.');
    }

    private function announcementCards(): Collection
    {
        return Announcement::query()
            ->where('is_active', true)
            ->where('audience', 'all')
            ->latest('published_at')
            ->limit(12)
            ->get()
            ->map(fn (Announcement $announcement) => [
                'title' => $announcement->title,
                'date' => optional($announcement->published_at)->format('d/m/Y') ?? optional($announcement->created_at)->format('d/m/Y'),
                'category' => 'Comunicado oficial',
                'summary' => str($announcement->body)->limit(130)->toString(),
                'body' => $announcement->body,
            ]);
    }

    private function newsCards(): Collection
    {
        return collect([
            [
                'title' => 'Feira pedagógica e mostra científica',
                'date' => '15/09/2026',
                'summary' => 'Os alunos vão apresentar projetos interdisciplinares em ciência, tecnologia e cidadania escolar.',
                'body' => 'A mostra científica reunirá turmas de vários níveis de ensino para apresentar experiências, maquetes e soluções práticas desenvolvidas ao longo do trimestre.',
                'badge' => 'Evento',
            ],
            [
                'title' => 'Semana cultural com actividades desportivas',
                'date' => '22/09/2026',
                'summary' => 'A escola prepara um conjunto de actividades culturais, torneios internos e momentos de integração da comunidade.',
                'body' => 'A programação inclui apresentações artísticas, debates estudantis, torneios entre turmas e actividades de integração com famílias e docentes.',
                'badge' => 'Vida escolar',
            ],
            [
                'title' => 'Projectos dos alunos em destaque',
                'date' => '02/10/2026',
                'summary' => 'As melhores iniciativas académicas e criativas dos estudantes serão publicadas nesta área pública da instituição.',
                'body' => 'Os projectos com melhor impacto educativo e social passam a ser destacados publicamente como exemplo de inovação e participação escolar.',
                'badge' => 'Projetos',
            ],
            [
                'title' => 'Resultados académicos do trimestre',
                'date' => '18/10/2026',
                'summary' => 'A direção pedagógica prepara a comunicação institucional com os principais indicadores do período avaliativo.',
                'body' => 'Os dados consolidados ajudarão encarregados e docentes a acompanhar o desempenho geral e a definir ações de reforço académico.',
                'badge' => 'Académico',
            ],
            [
                'title' => 'Feira vocacional para finalistas',
                'date' => '04/11/2026',
                'summary' => 'Os alunos finalistas terão contacto com diferentes áreas de formação superior e oportunidades técnicas.',
                'body' => 'A iniciativa pretende aproximar os finalistas de instituições de ensino e profissionais convidados, apoiando escolhas futuras.',
                'badge' => 'Orientação',
            ],
        ]);
    }

    private function slides(): Collection
    {
        return collect([
            [
                'title' => 'Abertura do ano letivo',
                'description' => 'Consulta as orientações gerais, horários iniciais e datas de arranque para todos os ciclos de ensino.',
                'button' => 'Ver comunicado',
                'anchor' => '#comunicados',
                'tag' => 'Ano letivo',
            ],
            [
                'title' => 'Matrículas e renovação de matrícula',
                'description' => 'A secretaria está a receber processos, validar documentação obrigatória e confirmar pagamentos administrativos.',
                'button' => 'Entrar em contacto',
                'anchor' => '#contactos',
                'tag' => 'Secretaria',
            ],
            [
                'title' => 'Calendário de avaliações',
                'description' => 'As principais datas de provas, momentos de avaliação e reuniões pedagógicas já estão disponíveis para consulta.',
                'button' => 'Conhecer cursos',
                'anchor' => route('public.courses'),
                'tag' => 'Avaliações',
            ],
            [
                'title' => 'Reunião de encarregados de educação',
                'description' => 'Mantém-te informado sobre encontros institucionais, comunicações gerais e avisos urgentes da escola.',
                'button' => 'Ler notícias',
                'anchor' => route('public.news'),
                'tag' => 'Comunidade',
            ],
        ]);
    }

    private function highlights(): Collection
    {
        return collect([
            [
                'title' => 'Educação',
                'description' => 'Acompanhamento escolar, matrículas, turmas e percurso académico.',
            ],
            [
                'title' => 'Secretaria',
                'description' => 'Documentos, validação de processos e formalização administrativa.',
            ],
            [
                'title' => 'Avaliação',
                'description' => 'Notas, calendários de prova, indicadores e controlo pedagógico.',
            ],
            [
                'title' => 'Gestão',
                'description' => 'Pagamentos, relatórios clicáveis, gráficos e supervisão institucional.',
            ],
        ]);
    }

    private function coursesCollection(): Collection
    {
        return collect([
            [
                'title' => 'Ciências Físicas e Biológicas',
                'description' => 'Formação com foco em matemática, biologia, química e preparação para áreas técnicas e universitárias.',
            ],
            [
                'title' => 'Ciências Económicas e Jurídicas',
                'description' => 'Percurso orientado para gestão, contabilidade, economia e bases de organização institucional.',
            ],
            [
                'title' => 'Letras e Ciências Humanas',
                'description' => 'Desenvolvimento de competências em línguas, história, geografia e pensamento crítico.',
            ],
        ]);
    }
}
