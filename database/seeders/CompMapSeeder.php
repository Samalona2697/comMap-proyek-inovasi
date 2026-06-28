<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\AssessmentScore;
use App\Models\Dimension;
use App\Models\Question;
use App\Models\Recommendation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CompMapSeeder extends Seeder
{
    public function run(): void
    {
        // ═══════════════════════════════════════════════════
        // 1. SEED 6 DIMENSI SDLC
        // ═══════════════════════════════════════════════════

        $dimensionsData = [
            [
                'name' => 'Analisis Kebutuhan',
                'slug' => 'analisis',
                'description' => 'Kemampuan mengidentifikasi, menganalisis, dan mendokumentasikan kebutuhan perangkat lunak dari stakeholder.',
                'weight' => 0.15,
                'industry_standard' => 80,
                'item_count' => 14,
                'sort_order' => 1,
            ],
            [
                'name' => 'Perancangan Sistem',
                'slug' => 'perancangan',
                'description' => 'Kemampuan merancang arsitektur, basis data, dan antarmuka sistem perangkat lunak.',
                'weight' => 0.17,
                'industry_standard' => 80,
                'item_count' => 14,
                'sort_order' => 2,
            ],
            [
                'name' => 'Implementasi & Pemrograman',
                'slug' => 'implementasi',
                'description' => 'Kemampuan menulis kode, menerapkan algoritma, dan menggunakan framework pengembangan modern.',
                'weight' => 0.20,
                'industry_standard' => 85,
                'item_count' => 15,
                'sort_order' => 3,
            ],
            [
                'name' => 'Pengujian Perangkat Lunak',
                'slug' => 'pengujian',
                'description' => 'Kemampuan merancang dan menjalankan pengujian perangkat lunak secara sistematis.',
                'weight' => 0.18,
                'industry_standard' => 80,
                'item_count' => 14,
                'sort_order' => 4,
            ],
            [
                'name' => 'Pemeliharaan & DevOps',
                'slug' => 'devops',
                'description' => 'Kemampuan mengelola deployment, monitoring, CI/CD pipeline, dan pemeliharaan sistem.',
                'weight' => 0.13,
                'industry_standard' => 80,
                'item_count' => 14,
                'sort_order' => 5,
            ],
            [
                'name' => 'Terminologi Teknis China',
                'slug' => 'china-tech',
                'description' => 'Ekosistem teknologi China: WeChat Mini-Program, Dubbo, Yunxiao, Alibaba Cloud, dll.',
                'weight' => 0.17,
                'industry_standard' => 75,
                'item_count' => 14,
                'sort_order' => 6,
            ],
        ];

        $dimensions = [];
        foreach ($dimensionsData as $data) {
            $dimensions[$data['slug']] = Dimension::create($data);
        }

        // ═══════════════════════════════════════════════════
        // 2. SEED 85 PERTANYAAN (14-15 per dimensi)
        // ═══════════════════════════════════════════════════

        $questions = [
            // ── Dimensi 1: Analisis Kebutuhan (14 item) ──
            'analisis' => [
                'Saya mampu mengidentifikasi stakeholder utama dalam proyek perangkat lunak.',
                'Saya mampu melakukan wawancara kebutuhan (requirements elicitation) dengan pengguna akhir.',
                'Saya memahami perbedaan antara kebutuhan fungsional dan non-fungsional.',
                'Saya mampu membuat dokumen Software Requirements Specification (SRS).',
                'Saya mampu menggunakan teknik Use Case Diagram untuk memodelkan kebutuhan.',
                'Saya memahami konsep User Story dan Acceptance Criteria dalam Agile.',
                'Saya mampu melakukan analisis kelayakan (feasibility analysis) proyek.',
                'Saya mampu memprioritaskan kebutuhan menggunakan metode MoSCoW atau serupa.',
                'Saya memahami teknik prototyping untuk validasi kebutuhan.',
                'Saya mampu mengelola perubahan kebutuhan (requirements change management).',
                'Saya mampu menggunakan tools manajemen kebutuhan seperti JIRA atau Trello.',
                'Saya memahami konsep traceability matrix untuk melacak kebutuhan.',
                'Saya mampu menganalisis kebutuhan keamanan dan privasi sistem.',
                'Saya mampu membuat Business Process Model menggunakan BPMN atau flowchart.',
            ],

            // ── Dimensi 2: Perancangan Sistem (14 item) ──
            'perancangan' => [
                'Saya mampu merancang arsitektur perangkat lunak (monolithic, microservices, SOA).',
                'Saya memahami dan mampu menerapkan Design Pattern (Singleton, Factory, Observer, dll.).',
                'Saya mampu membuat Entity-Relationship Diagram (ERD) untuk desain database.',
                'Saya mampu merancang RESTful API dengan endpoint yang terstruktur.',
                'Saya memahami prinsip SOLID dalam perancangan berorientasi objek.',
                'Saya mampu membuat Class Diagram dan Sequence Diagram menggunakan UML.',
                'Saya mampu merancang skema database relasional yang ternormalisasi.',
                'Saya memahami konsep Domain-Driven Design (DDD).',
                'Saya mampu merancang antarmuka pengguna (UI/UX) yang user-friendly.',
                'Saya memahami konsep caching strategy (Redis, Memcached) dalam desain sistem.',
                'Saya mampu merancang sistem dengan skalabilitas horizontal dan vertikal.',
                'Saya memahami konsep event-driven architecture.',
                'Saya mampu membuat wireframe dan mockup menggunakan tools desain.',
                'Saya memahami prinsip Clean Architecture dan layered architecture.',
            ],

            // ── Dimensi 3: Implementasi & Pemrograman (15 item) ──
            'implementasi' => [
                'Saya menguasai minimal satu bahasa pemrograman backend (Java, Python, PHP, Go, dll.).',
                'Saya menguasai minimal satu bahasa/framework frontend (React, Vue, Angular, dll.).',
                'Saya mampu mengimplementasikan operasi CRUD lengkap pada aplikasi web.',
                'Saya memahami dan mampu menerapkan konsep OOP (Encapsulation, Inheritance, Polymorphism).',
                'Saya mampu menggunakan version control system (Git) secara efektif.',
                'Saya mampu mengimplementasikan autentikasi dan otorisasi (OAuth, JWT, Session).',
                'Saya memahami konsep asynchronous programming dan callback/promise/async-await.',
                'Saya mampu mengimplementasikan koneksi database menggunakan ORM (Eloquent, Hibernate, dll.).',
                'Saya mampu menulis kode yang bersih, terdokumentasi, dan mengikuti coding standards.',
                'Saya mampu mengimplementasikan error handling dan logging yang baik.',
                'Saya memahami struktur data dan algoritma dasar (sorting, searching, tree, graph).',
                'Saya mampu menggunakan package manager (npm, composer, pip) dan dependency management.',
                'Saya mampu mengimplementasikan real-time communication (WebSocket, SSE).',
                'Saya memahami konsep containerization menggunakan Docker.',
                'Saya mampu melakukan code review dan refactoring kode legacy.',
            ],

            // ── Dimensi 4: Pengujian Perangkat Lunak (14 item) ──
            'pengujian' => [
                'Saya memahami perbedaan antara Unit Test, Integration Test, dan E2E Test.',
                'Saya mampu menulis unit test menggunakan framework testing (PHPUnit, JUnit, Jest, dll.).',
                'Saya memahami konsep Test-Driven Development (TDD).',
                'Saya mampu menggunakan tools automated testing (Selenium, Cypress, Playwright).',
                'Saya memahami teknik black-box dan white-box testing.',
                'Saya mampu melakukan performance testing dan load testing.',
                'Saya memahami konsep code coverage dan mampu menganalisis hasilnya.',
                'Saya mampu membuat test plan dan test case yang komprehensif.',
                'Saya memahami konsep regression testing dan smoke testing.',
                'Saya mampu menggunakan tools bug tracking untuk melaporkan dan melacak defect.',
                'Saya mampu melakukan security testing dasar (SQL injection, XSS, CSRF).',
                'Saya memahami konsep mocking dan stubbing dalam pengujian.',
                'Saya mampu melakukan API testing menggunakan Postman atau tools serupa.',
                'Saya memahami konsep Continuous Testing dalam pipeline CI/CD.',
            ],

            // ── Dimensi 5: Pemeliharaan & DevOps (14 item) ──
            'devops' => [
                'Saya mampu melakukan deployment aplikasi ke server production.',
                'Saya memahami konsep CI/CD pipeline dan mampu mengkonfigurasinya.',
                'Saya mampu menggunakan tools monitoring (Prometheus, Grafana, New Relic).',
                'Saya memahami konsep Infrastructure as Code (Terraform, Ansible).',
                'Saya mampu mengelola server Linux dan melakukan administrasi sistem dasar.',
                'Saya memahami konsep cloud computing (AWS, GCP, Azure) dan layanannya.',
                'Saya mampu mengkonfigurasi reverse proxy dan load balancer (Nginx, HAProxy).',
                'Saya mampu mengelola database di production (backup, restore, migration).',
                'Saya memahami konsep Blue-Green Deployment dan Canary Release.',
                'Saya mampu melakukan troubleshooting dan debugging pada production environment.',
                'Saya memahami konsep container orchestration (Kubernetes, Docker Swarm).',
                'Saya mampu mengelola environment variables dan secrets management.',
                'Saya memahami konsep disaster recovery dan business continuity planning.',
                'Saya mampu mengimplementasikan centralized logging (ELK Stack, Graylog).',
            ],

            // ── Dimensi 6: Terminologi Teknis China (14 item) ──
            'china-tech' => [
                'Saya memahami konsep dan arsitektur WeChat Mini-Program (微信小程序).',
                'Saya mampu mengembangkan atau memodifikasi WeChat Mini-Program.',
                'Saya memahami arsitektur microservice framework Dubbo (Apache Dubbo).',
                'Saya mampu menggunakan atau mengkonfigurasi layanan berbasis Dubbo.',
                'Saya memahami ekosistem Alibaba Cloud (Aliyun/阿里云) dan layanan utamanya.',
                'Saya mampu menggunakan platform DevOps Yunxiao (云效) untuk CI/CD.',
                'Saya memahami konsep Alipay Mini-Program dan perbedaannya dengan WeChat.',
                'Saya memahami arsitektur dan penggunaan framework Spring Cloud Alibaba.',
                'Saya mampu menggunakan Nacos untuk service discovery dan konfigurasi.',
                'Saya memahami konsep dan penggunaan message queue RocketMQ.',
                'Saya memahami terminologi pengembangan di ekosistem Tencent Cloud.',
                'Saya mampu menggunakan Ant Design atau WeUI untuk frontend development.',
                'Saya memahami regulasi dan standar keamanan data di China (PIPL/个人信息保护法).',
                'Saya memahami perbedaan ekosistem tech stack China vs. Western dalam konteks SDLC.',
            ],
        ];

        foreach ($questions as $dimensionSlug => $items) {
            $dimension = $dimensions[$dimensionSlug];
            foreach ($items as $index => $text) {
                Question::create([
                    'dimension_id' => $dimension->id,
                    'order' => $index + 1,
                    'text' => $text,
                ]);
            }
        }

        // ═══════════════════════════════════════════════════
        // 3. SEED REKOMENDASI PER DIMENSI
        // ═══════════════════════════════════════════════════

        $recommendations = [
            'analisis' => [
                ['title' => 'Pelajari Teknik Requirements Elicitation', 'description' => 'Ikuti kursus online tentang Business Analysis dan teknik wawancara stakeholder untuk meningkatkan kemampuan analisis kebutuhan.', 'icon' => 'clipboard-list'],
                ['title' => 'Praktikkan User Story Mapping', 'description' => 'Gunakan tools seperti Miro atau FigJam untuk membuat User Story Map dari proyek nyata.', 'icon' => 'map'],
                ['title' => 'Buat Portfolio SRS', 'description' => 'Dokumentasikan minimal 3 proyek dengan SRS lengkap menggunakan standar IEEE 830.', 'icon' => 'document-text'],
            ],
            'perancangan' => [
                ['title' => 'Kuasai Design Patterns', 'description' => 'Pelajari buku "Head First Design Patterns" dan implementasikan setiap pattern dalam proyek kecil.', 'icon' => 'puzzle-piece'],
                ['title' => 'Latihan Merancang System Design', 'description' => 'Ikuti platform seperti SystemDesignPrimer di GitHub untuk berlatih merancang sistem berskala besar.', 'icon' => 'server'],
                ['title' => 'Bangun RESTful API dari Nol', 'description' => 'Buat API lengkap dengan dokumentasi Swagger/OpenAPI untuk portofolio.', 'icon' => 'code-bracket'],
            ],
            'implementasi' => [
                ['title' => 'Kontribusi ke Open Source', 'description' => 'Berkontribusi ke proyek open source di GitHub untuk meningkatkan keterampilan kolaborasi dan coding.', 'icon' => 'globe-alt'],
                ['title' => 'Ikuti Coding Challenge Harian', 'description' => 'Selesaikan tantangan di LeetCode atau HackerRank untuk mengasah algoritma dan struktur data.', 'icon' => 'academic-cap'],
                ['title' => 'Bangun Full-Stack Project', 'description' => 'Buat aplikasi full-stack lengkap dengan frontend, backend, database, dan deployment.', 'icon' => 'rocket-launch'],
            ],
            'pengujian' => [
                ['title' => 'Terapkan TDD pada Proyek Baru', 'description' => 'Mulai proyek baru dengan pendekatan Test-Driven Development untuk membangun kebiasaan testing.', 'icon' => 'shield-check'],
                ['title' => 'Pelajari Automation Testing', 'description' => 'Kuasai Cypress atau Playwright untuk E2E testing dan integrasikan ke pipeline CI/CD.', 'icon' => 'cog'],
                ['title' => 'Buat Test Plan Komprehensif', 'description' => 'Dokumentasikan test strategy lengkap untuk proyek portofolio dengan coverage > 80%.', 'icon' => 'document-check'],
            ],
            'devops' => [
                ['title' => 'Setup Pipeline CI/CD', 'description' => 'Buat pipeline CI/CD menggunakan GitHub Actions atau GitLab CI untuk proyek personal.', 'icon' => 'arrow-path'],
                ['title' => 'Pelajari Docker & Kubernetes', 'description' => 'Containerize aplikasi dengan Docker dan deploy ke Kubernetes cluster (minikube).', 'icon' => 'cube'],
                ['title' => 'Praktikkan Cloud Deployment', 'description' => 'Deploy aplikasi ke AWS/GCP/Azure menggunakan layanan managed dan dokumentasikan prosesnya.', 'icon' => 'cloud'],
            ],
            'china-tech' => [
                ['title' => 'Pelajari WeChat Mini-Program', 'description' => 'Ikuti dokumentasi resmi WeChat dan buat Mini-Program sederhana menggunakan WXML dan WXSS.', 'icon' => 'device-phone-mobile'],
                ['title' => 'Eksplorasi Ekosistem Alibaba Cloud', 'description' => 'Daftar akun Alibaba Cloud gratis dan coba layanan utama seperti ECS, OSS, dan Yunxiao.', 'icon' => 'cloud'],
                ['title' => 'Setup Pipeline CI/CD dengan Yunxiao', 'description' => 'Konfigurasi pipeline deployment otomatis menggunakan platform Yunxiao (云效).', 'icon' => 'arrow-path'],
            ],
        ];

        foreach ($recommendations as $dimensionSlug => $items) {
            $dimension = $dimensions[$dimensionSlug];
            foreach ($items as $item) {
                Recommendation::create([
                    'dimension_id' => $dimension->id,
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'icon' => $item['icon'],
                ]);
            }
        }

        // ═══════════════════════════════════════════════════
        // 4. SEED USER DUMMY
        // ═══════════════════════════════════════════════════

        $user = User::create([
            'name' => 'Ayu Ramadhani',
            'email' => 'ayu@compmap.test',
            'password' => Hash::make('password'),
            'role' => 'Mahasiswa',
        ]);

        // ═══════════════════════════════════════════════════
        // 5. SEED 4 RIWAYAT ASESMEN (data sample)
        // ═══════════════════════════════════════════════════

        $assessmentHistory = [
            [
                'total_ik' => 36.4,
                'category' => 'beginner',
                'strongest_dimension' => 'Analisis Kebutuhan',
                'weakest_dimension' => 'Pemeliharaan & DevOps',
                'completed_at' => '2025-10-15 10:00:00',
                'scores' => [
                    'analisis' => ['score' => 50, 'gap' => -37.5],
                    'perancangan' => ['score' => 40, 'gap' => -50.0],
                    'implementasi' => ['score' => 45, 'gap' => -47.1],
                    'pengujian' => ['score' => 35, 'gap' => -56.3],
                    'devops' => ['score' => 20, 'gap' => -75.0],
                    'china-tech' => ['score' => 15, 'gap' => -80.0],
                ],
            ],
            [
                'total_ik' => 41.8,
                'category' => 'intermediate',
                'strongest_dimension' => 'Analisis Kebutuhan',
                'weakest_dimension' => 'Terminologi Teknis China',
                'completed_at' => '2026-01-08 14:30:00',
                'scores' => [
                    'analisis' => ['score' => 57, 'gap' => -28.8],
                    'perancangan' => ['score' => 48, 'gap' => -40.0],
                    'implementasi' => ['score' => 52, 'gap' => -38.8],
                    'pengujian' => ['score' => 40, 'gap' => -50.0],
                    'devops' => ['score' => 28, 'gap' => -65.0],
                    'china-tech' => ['score' => 18, 'gap' => -76.0],
                ],
            ],
            [
                'total_ik' => 47.2,
                'category' => 'intermediate',
                'strongest_dimension' => 'Implementasi & Pemrograman',
                'weakest_dimension' => 'Pemeliharaan & DevOps',
                'completed_at' => '2026-03-20 09:15:00',
                'scores' => [
                    'analisis' => ['score' => 62, 'gap' => -22.5],
                    'perancangan' => ['score' => 55, 'gap' => -31.3],
                    'implementasi' => ['score' => 60, 'gap' => -29.4],
                    'pengujian' => ['score' => 48, 'gap' => -40.0],
                    'devops' => ['score' => 32, 'gap' => -60.0],
                    'china-tech' => ['score' => 25, 'gap' => -66.7],
                ],
            ],
            [
                'total_ik' => 52.5,
                'category' => 'intermediate',
                'strongest_dimension' => 'Implementasi & Pemrograman',
                'weakest_dimension' => 'Terminologi Teknis China',
                'completed_at' => '2026-05-12 16:45:00',
                'scores' => [
                    'analisis' => ['score' => 65.5, 'gap' => -18.1],
                    'perancangan' => ['score' => 62, 'gap' => -22.5],
                    'implementasi' => ['score' => 70.5, 'gap' => -17.1],
                    'pengujian' => ['score' => 56, 'gap' => -30.0],
                    'devops' => ['score' => 53, 'gap' => -33.8],
                    'china-tech' => ['score' => 41, 'gap' => -45.3],
                ],
            ],
        ];

        foreach ($assessmentHistory as $data) {
            $assessment = Assessment::create([
                'user_id' => $user->id,
                'total_ik' => $data['total_ik'],
                'category' => $data['category'],
                'strongest_dimension' => $data['strongest_dimension'],
                'weakest_dimension' => $data['weakest_dimension'],
                'completed_at' => $data['completed_at'],
            ]);

            foreach ($data['scores'] as $dimSlug => $scoreData) {
                AssessmentScore::create([
                    'assessment_id' => $assessment->id,
                    'dimension_id' => $dimensions[$dimSlug]->id,
                    'score' => $scoreData['score'],
                    'gap_percentage' => $scoreData['gap'],
                ]);
            }
        }
    }
}
