# SierraTecnologia Stalker

**SierraTecnologia Stalker** - Sistema completo de gerenciamento de arquivos e mídias para Laravel, com processamento avançado de imagens, detecção facial e codificação de vídeos.

[![Packagist](https://img.shields.io/packagist/v/sierratecnologia/stalker.svg?label=Packagist&style=flat-square)](https://packagist.org/packages/sierratecnologia/stalker)
[![Scrutinizer Code Quality](https://img.shields.io/scrutinizer/g/sierratecnologia/stalker.svg?label=Scrutinizer&style=flat-square)](https://scrutinizer-ci.com/g/sierratecnologia/stalker/)
[![CI](https://github.com/sierratecnologia/stalker/actions/workflows/ci.yml/badge.svg)](https://github.com/sierratecnologia/stalker/actions/workflows/ci.yml)
[![PHPStan](https://img.shields.io/badge/PHPStan-level%205-brightgreen.svg?style=flat-square)](https://phpstan.org/)
[![StyleCI](https://styleci.io/repos/60968880/shield)](https://styleci.io/repos/60968880)
[![License](https://img.shields.io/packagist/l/sierratecnologia/stalker.svg?label=License&style=flat-square)](https://github.com/sierratecnologia/stalker/blob/master/LICENSE)

---

## Sumário

- [Introdução](#introdução)
- [Instalação](#instalação)
- [Arquitetura e Estrutura Interna](#arquitetura-e-estrutura-interna)
- [Principais Componentes](#principais-componentes)
- [Uso Prático](#uso-prático)
- [Integração com o Ecossistema SierraTecnologia](#integração-com-o-ecossistema-sierratecnologia)
- [Extensão e Customização](#extensão-e-customização)
- [Exemplos Reais](#exemplos-reais)
- [Guia de Contribuição](#guia-de-contribuição)
- [Ferramentas de Qualidade](#ferramentas-de-qualidade)

---

## Introdução

### O que é o Stalker

O **Stalker** é uma biblioteca Laravel completa desenvolvida pela SierraTecnologia para gerenciamento avançado de arquivos e mídias. Oferece uma solução integrada para upload, processamento, armazenamento e organização de arquivos multimídia em aplicações PHP/Laravel.

### Objetivo e Filosofia

O projeto foi desenvolvido com os seguintes objetivos:

- **Centralização**: Unificar o gerenciamento de mídias em uma única biblioteca robusta
- **Extensibilidade**: Permitir fácil integração com múltiplos backends de armazenamento
- **Performance**: Processamento otimizado de imagens e vídeos
- **Padronização**: Seguir as melhores práticas e padrões da SierraTecnologia

### Benefícios

- **Gerenciamento de Arquivos**: Upload, organização e controle de arquivos
- **Processamento de Imagens**: Geração automática de thumbnails, extração de metadados EXIF, análise de cores
- **Detecção Facial**: Identificação e destaque de faces em imagens
- **Codificação de Vídeos**: Processamento e encoding de vídeos via filas
- **Multi-Storage**: Suporte a Google Drive, Dropbox, SFTP, ZIP e armazenamento local
- **Integração MediaLibrary**: Compatibilidade com Spatie Laravel MediaLibrary

### Ecossistema SierraTecnologia

O Stalker integra-se perfeitamente com outros pacotes da SierraTecnologia:

- **Muleta**: Pacote base de suporte
- **Pedreiro**: Models e funcionalidades base
- **Rica**: Configurações de storage e disk

---

## Instalação

### Requisitos Mínimos

- PHP 8.1 ou superior
- Laravel 9.x, 10.x ou 11.x
- Extensões PHP: `gd`, `exif`, `imagick`, `mbstring`, `json`

### Via Composer

```bash
composer require sierratecnologia/stalker
```

### Publicação de Configurações

```bash
# Publicar todas as configurações
php artisan vendor:publish --provider="Stalker\StalkerProvider"

# Publicar configurações específicas
php artisan vendor:publish --tag="stalker-config"
php artisan vendor:publish --tag="stalker-migrations"
php artisan vendor:publish --tag="stalker-views"
```

### Arquivos de Configuração

Após a publicação, os seguintes arquivos estarão disponíveis:

- `config/sitec/stalker.php` - Configuração principal
- `config/encode.php` - Codificação de vídeos
- `config/image.php` - Processamento de imagens
- `config/imagecache.php` - Cache de imagens
- `config/media-library.php` - Spatie MediaLibrary

### Migrações

Execute as migrações para criar as tabelas necessárias:

```bash
php artisan migrate
```

### Service Provider

O Service Provider é registrado automaticamente via auto-discovery do Laravel. Para registro manual:

```php
// config/app.php
'providers' => [
    // ...
    Stalker\StalkerProvider::class,
],

'aliases' => [
    // ...
    'Stalker' => Stalker\Facades\Stalker::class,
],
```

---

## Arquitetura e Estrutura Interna

### Estrutura de Diretórios

```
src/
├── Builders/           # Query builders customizados
├── Console/            # Comandos de console
├── Contracts/          # Interfaces e contratos
├── Elements/           # Componentes de UI
├── Events/             # Eventos do sistema
├── Exceptions/         # Exceções customizadas
├── Facades/            # Fachadas de acesso
├── Http/
│   ├── Controllers/    # Controladores HTTP
│   ├── Policies/       # Políticas de autorização
│   ├── Requests/       # Form requests
│   └── Resources/      # API resources
├── Managers/           # Gerenciadores de domínio
├── Models/             # Models Eloquent
├── Observers/          # Observers de models
├── Processing/         # Processadores de dados
├── Providers/          # Service providers
├── Repositories/       # Repositórios de dados
├── Services/           # Serviços de negócio
├── Template/           # Templates e markup
├── Traits/             # Traits reutilizáveis
├── Utils/              # Utilitários
└── ValueObjects/       # Value objects
```

### Padrões Arquiteturais

#### Repository Pattern
Abstração da camada de dados para queries complexas:

```php
namespace Stalker\Repositories;

class FileRepository
{
    public function paginated(): Collection;
    public function search(string $input): array;
    public function store(array $data): Model;
}
```

#### Manager Pattern
Encapsulamento de lógica de domínio complexa:

```php
namespace Stalker\Managers;

class ARPhotoManager implements PhotoManager
{
    public function create(array $attributes): PhotoEntity;
    public function updateById(int $id, array $attributes): PhotoEntity;
    public function getById(int $id): PhotoEntity;
}
```

#### Observer Pattern
Processamento automático via eventos:

```php
// Eventos registrados automaticamente
Event::listen('eloquent.saving:*', [Encoding::class, 'onSaving']);
Event::listen('eloquent.deleted:*', [Encoding::class, 'onDeleted']);
```

#### Builder Pattern
Query builders fluentes para consultas complexas:

```php
namespace Stalker\Builders;

class PhotoBuilder extends Builder
{
    public function whereCreatedByUserIdEquals(int $userId): self;
    public function whereHasNoPosts(): self;
    public function withEntityRelations(): self;
}
```

### Fluxo de Comunicação

```
Controller → Service → Manager → Repository → Model
     ↓          ↓         ↓          ↓          ↓
  Request   Business   Domain    Database   Eloquent
  Handling   Logic     Logic      Access     ORM
```

### Convenções SierraTecnologia

- **Namespaces**: PSR-4 com raiz em `Stalker\`
- **Models**: Extendem `Pedreiro\Models\Base`
- **Controllers**: Extendem `BaseController`
- **Configurações**: Prefixo `sitec/` para configs da empresa
- **Logging**: Canal dedicado `sitec-stalker`

---

## Principais Componentes

### Facades

#### Stalker Facade
```php
use Stalker\Facades\Stalker;

// Acesso principal ao sistema
$stalker = Stalker::getInstance();
```

#### Images Facade
```php
use Stalker\Facades\Images;

// Operações especializadas de imagem
Images::process($path);
```

### Models

#### Photo
Model principal para fotos:

```php
namespace Stalker\Models;

class Photo extends Base
{
    protected $fillable = ['created_by_user_id', 'path'];

    // Relacionamentos
    public function createdByUser(): BelongsTo;
    public function location(): BelongsTo;
    public function thumbnails(): HasMany;

    // Atributos
    public $avg_color;    // Cor dominante (HEX)
    public $metadata;     // Dados EXIF
}
```

#### Media
Compatível com Spatie MediaLibrary:

```php
namespace Stalker\Models;

class Media extends Base
{
    protected $casts = [
        'manipulations' => 'array',
        'custom_properties' => 'array',
        'responsive_images' => 'array',
    ];
}
```

#### Album e PhotoAlbum
Organização de mídias em álbuns:

```php
namespace Stalker\Models;

class PhotoAlbum extends Base
{
    protected $fillable = ['name', 'description', 'folder_id'];

    public function photos(): HasMany;
    public function user(): BelongsTo;
}
```

### Services

#### FileService
Operações de arquivo:

```php
namespace Stalker\Services;

class FileService
{
    public static function saveFile(string $fileName, string $directory, array $fileTypes): array;
    public static function saveClone(string $fileName, string $directory, array $fileTypes): array;
    public static function fileAsPublicAsset(string $fileName): string;
    public static function filePreview(string $fileName): string;
}
```

#### MediaService
Navegação e listagem de mídias:

```php
namespace Stalker\Services;

class MediaService
{
    public function allFiles(string $folder): array;
    public function files(string $folder, bool $details = false): array;
}
```

### Managers

#### ImagineImageProcessor
Processamento avançado de imagens:

```php
namespace Stalker\Managers;

class ImagineImageProcessor implements ImageProcessor
{
    public function open(string $path): ImageProcessor;
    public function close(): ImageProcessor;
    public function getAvgColor(): string;      // Cor dominante HEX
    public function getMetadata(): array;       // Dados EXIF
    public function createThumbnails(): array;  // Gera múltiplos tamanhos
}
```

### Contracts (Interfaces)

#### ImageProcessor
```php
namespace Stalker\Contracts;

interface ImageProcessor
{
    public function open(string $path): ImageProcessor;
    public function close(): ImageProcessor;
    public function getAvgColor(): string;
    public function getMetadata(): array;
    public function createThumbnails(): array;
}
```

#### PhotoManager
```php
namespace Stalker\Contracts;

interface PhotoManager
{
    public function create(array $attributes): PhotoEntity;
    public function updateById(int $id, array $attributes): PhotoEntity;
    public function getById(int $id): PhotoEntity;
    public function deleteById(int $id): PhotoEntity;
}
```

### Traits

#### HasImages
Adiciona relacionamento de imagens a qualquer model:

```php
use Stalker\Traits\HasImages;

class Product extends Model
{
    use HasImages;

    // Agora o model tem:
    // $product->images()
    // $product->img('thumbnail')
}
```

#### HasPhoto
Relacionamento específico para fotos:

```php
use Stalker\Traits\HasPhoto;

class User extends Model
{
    use HasPhoto;

    // $user->photo()
}
```

#### Encodable
Adiciona capacidade de encoding a models:

```php
use Stalker\Traits\Encodable;

class Video extends Model
{
    use Encodable;

    // Triggers automáticos de encoding
}
```

### Processing

#### FaceDetector
Detecção de faces em imagens:

```php
namespace Stalker\Processing;

class FaceDetector
{
    public function detect(string $imagePath): array;
    public function highlightFaces(string $imagePath): string;
}
```

### Exceptions

```php
namespace Stalker\Exceptions;

// Upload de arquivo falhou
class FileUploadException extends Exception;

// Upload de imagem falhou
class ImageUploadException extends Exception;

// Face não encontrada
class NoFaceException extends Exception;
```

---

## Uso Prático

### Upload de Arquivos

```php
use Stalker\Services\FileService;
use Stalker\Http\Requests\FileRequest;

class UploadController extends Controller
{
    public function store(FileRequest $request)
    {
        $file = $request->file('arquivo');

        $result = FileService::saveFile(
            $file->getClientOriginalName(),
            'uploads/documents',
            ['pdf', 'doc', 'docx']
        );

        return response()->json([
            'path' => $result['path'],
            'url' => $result['url'],
        ]);
    }
}
```

### Processamento de Imagens

```php
use Stalker\Managers\ImagineImageProcessor;
use Stalker\Models\Photo;

class PhotoController extends Controller
{
    public function __construct(
        private ImagineImageProcessor $processor
    ) {}

    public function process(Request $request)
    {
        $imagePath = $request->file('image')->store('photos');

        // Processar imagem
        $this->processor->open(storage_path("app/{$imagePath}"));

        $metadata = $this->processor->getMetadata();
        $avgColor = $this->processor->getAvgColor();
        $thumbnails = $this->processor->createThumbnails();

        $this->processor->close();

        // Salvar no banco
        $photo = Photo::create([
            'path' => $imagePath,
            'avg_color' => $avgColor,
            'metadata' => json_encode($metadata),
            'created_by_user_id' => auth()->id(),
        ]);

        return response()->json($photo);
    }
}
```

### Gerenciamento de Álbuns

```php
use Stalker\Models\PhotoAlbum;
use Stalker\Models\Photo;

class AlbumController extends Controller
{
    public function create(Request $request)
    {
        $album = PhotoAlbum::create([
            'name' => $request->name,
            'description' => $request->description,
            'user_id' => auth()->id(),
        ]);

        return response()->json($album);
    }

    public function addPhoto(PhotoAlbum $album, Request $request)
    {
        $photo = Photo::find($request->photo_id);
        $photo->photo_album_id = $album->id;
        $photo->save();

        return response()->json([
            'message' => 'Foto adicionada ao álbum',
        ]);
    }

    public function listPhotos(PhotoAlbum $album)
    {
        $photos = $album->photos()
            ->with('thumbnails')
            ->orderBy('position')
            ->get();

        return response()->json($photos);
    }
}
```

### Usando Query Builders

```php
use Stalker\Models\Photo;

// Buscar fotos com filtros avançados
$photos = Photo::query()
    ->whereCreatedByUserIdEquals($userId)
    ->whereCreatedAtLessThan(now()->subDays(30))
    ->whereHasNoPosts()
    ->withEntityRelations()
    ->paginate(20);
```

### Navegação de Mídias

```php
use Stalker\Services\MediaService;

class MediaBrowserController extends Controller
{
    public function __construct(
        private MediaService $mediaService
    ) {}

    public function index(Request $request)
    {
        $folder = $request->get('folder', '/');

        $files = $this->mediaService->files($folder, details: true);

        return view('media.browser', compact('files'));
    }

    public function tree()
    {
        $allFiles = $this->mediaService->allFiles('/');

        return response()->json($allFiles);
    }
}
```

### Detecção Facial

```php
use Stalker\Processing\FaceDetector;

class FaceController extends Controller
{
    public function detect(Request $request)
    {
        $detector = new FaceDetector();

        try {
            $faces = $detector->detect($request->image_path);

            return response()->json([
                'faces_count' => count($faces),
                'faces' => $faces,
            ]);
        } catch (NoFaceException $e) {
            return response()->json([
                'faces_count' => 0,
                'message' => 'Nenhuma face detectada',
            ]);
        }
    }
}
```

### Boas Práticas

1. **Use Dependency Injection**: Injete services e managers via construtor
2. **Valide Uploads**: Sempre use Form Requests para validação
3. **Processe em Background**: Use filas para operações pesadas
4. **Cache Thumbnails**: Configure o image cache adequadamente
5. **Limpe Arquivos Órfãos**: Implemente rotinas de limpeza

---

## Integração com o Ecossistema SierraTecnologia

### Pacotes Relacionados

O Stalker integra-se com diversos pacotes da SierraTecnologia:

- **Muleta**: Funções helpers e suporte base
- **Pedreiro**: Models base e funcionalidades compartilhadas
- **Rica**: Configurações de storage e filesystem

### Padrões de Versionamento

A SierraTecnologia adota o **Versionamento Semântico** (SemVer):

- **MAJOR**: Mudanças incompatíveis com versões anteriores
- **MINOR**: Novas funcionalidades compatíveis
- **PATCH**: Correções de bugs compatíveis

### Pipelines CI/CD

O projeto utiliza GitHub Actions para automação:

```yaml
# .github/workflows/ci.yml
jobs:
  tests:        # PHPUnit em múltiplas versões PHP/Laravel
  static-analysis:  # PHPStan nível 5
  code-style:   # PHPCS padrão PSR-12
  psalm:        # Análise estática Psalm
```

### Uso Padronizado entre Equipes

Para garantir consistência:

1. **Configuração Centralizada**: Use configs publicadas
2. **Facades**: Acesse funcionalidades via Stalker facade
3. **Contracts**: Implemente interfaces ao estender
4. **Traits**: Use traits para funcionalidades comuns
5. **Events**: Escute eventos para integrações

### Exemplo de Integração

```php
// Em um módulo de CRM
use Stalker\Facades\Stalker;
use Stalker\Traits\HasImages;

class Cliente extends Model
{
    use HasImages;

    public function uploadDocumento($arquivo)
    {
        return Stalker::upload($arquivo, [
            'directory' => "clientes/{$this->id}/documentos",
            'allowed_types' => ['pdf', 'jpg', 'png'],
        ]);
    }
}
```

---

## Extensão e Customização

### Criar Novo Gateway de Storage

```php
namespace App\Stalker\Gateways;

use League\Flysystem\FilesystemAdapter;

class CustomStorageGateway implements FilesystemAdapter
{
    // Implementar métodos do Flysystem
    public function write(string $path, string $contents, Config $config): void
    {
        // Lógica customizada
    }

    public function read(string $path): string
    {
        // Lógica customizada
    }
}
```

### Estender ImageProcessor

```php
namespace App\Stalker\Processors;

use Stalker\Contracts\ImageProcessor;

class CustomImageProcessor implements ImageProcessor
{
    public function open(string $path): ImageProcessor
    {
        // Implementação customizada
        return $this;
    }

    public function getAvgColor(): string
    {
        // Algoritmo customizado de análise de cor
    }

    public function createThumbnails(): array
    {
        // Tamanhos customizados
    }
}
```

### Registrar Implementação Customizada

```php
// AppServiceProvider.php
use Stalker\Contracts\ImageProcessor;
use App\Stalker\Processors\CustomImageProcessor;

public function register()
{
    $this->app->bind(ImageProcessor::class, CustomImageProcessor::class);
}
```

### Criar Observer Customizado

```php
namespace App\Observers;

use Stalker\Models\Photo;

class PhotoObserver
{
    public function created(Photo $photo)
    {
        // Processamento adicional
        dispatch(new ProcessPhotoJob($photo));
    }
}

// Registrar
Photo::observe(PhotoObserver::class);
```

### Estender Models

```php
namespace App\Models;

use Stalker\Models\Photo as StalkerPhoto;

class Photo extends StalkerPhoto
{
    protected $appends = ['full_url'];

    public function getFullUrlAttribute(): string
    {
        return asset("storage/{$this->path}");
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
```

### Compatibilidade Futura

Para manter compatibilidade:

1. **Use Interfaces**: Sempre programe para contratos
2. **Evite Métodos Privados**: Prefira `protected` para extensibilidade
3. **Documente Mudanças**: Mantenha CHANGELOG atualizado
4. **Teste Extensões**: Crie testes para código customizado
5. **Versione Corretamente**: Siga SemVer estritamente

---

## Exemplos Reais

### Caso 1: Sistema de Galeria de Produtos

**Cenário**: E-commerce precisa gerenciar imagens de produtos com múltiplos tamanhos.

```php
// ProductController.php
use Stalker\Managers\ImagineImageProcessor;
use Stalker\Services\FileService;

class ProductController extends Controller
{
    public function uploadImages(Product $product, Request $request)
    {
        $processor = app(ImagineImageProcessor::class);

        foreach ($request->file('images') as $image) {
            // Salvar original
            $path = FileService::saveFile(
                $image->getClientOriginalName(),
                "products/{$product->id}",
                ['jpg', 'png', 'webp']
            );

            // Processar
            $processor->open(storage_path("app/{$path['path']}"));
            $thumbnails = $processor->createThumbnails();
            $avgColor = $processor->getAvgColor();
            $processor->close();

            // Associar ao produto
            $product->images()->create([
                'path' => $path['path'],
                'avg_color' => $avgColor,
                'thumbnails' => $thumbnails,
            ]);
        }

        return response()->json([
            'message' => 'Imagens processadas com sucesso',
            'count' => count($request->file('images')),
        ]);
    }
}
```

**Benefícios**:
- Thumbnails gerados automaticamente
- Cor dominante para design responsivo
- Organização por produto

### Caso 2: Sistema de Documentos Corporativos

**Cenário**: Empresa precisa gerenciar documentos com versionamento.

```php
// DocumentController.php
use Stalker\Services\FileService;
use Stalker\Models\File;

class DocumentController extends Controller
{
    public function upload(Request $request)
    {
        $file = $request->file('document');

        $result = FileService::saveFile(
            $file->getClientOriginalName(),
            "documents/{$request->department}/" . date('Y/m'),
            ['pdf', 'doc', 'docx', 'xls', 'xlsx']
        );

        $document = File::create([
            'name' => $file->getClientOriginalName(),
            'path' => $result['path'],
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'uploaded_by' => auth()->id(),
            'department' => $request->department,
        ]);

        return response()->json($document);
    }
}
```

### Caso 3: Álbum de Fotos de Eventos

**Cenário**: Sistema de eventos com galerias de fotos.

```php
// EventGalleryController.php
use Stalker\Models\PhotoAlbum;
use Stalker\Models\Photo;
use Stalker\Processing\FaceDetector;

class EventGalleryController extends Controller
{
    public function createAlbum(Event $event, Request $request)
    {
        $album = PhotoAlbum::create([
            'name' => $event->name,
            'description' => "Fotos do evento {$event->name}",
            'user_id' => auth()->id(),
        ]);

        $event->photo_album_id = $album->id;
        $event->save();

        return response()->json($album);
    }

    public function detectFaces(Photo $photo)
    {
        $detector = new FaceDetector();
        $faces = $detector->detect(storage_path("app/{$photo->path}"));

        $photo->metadata = array_merge(
            json_decode($photo->metadata, true) ?? [],
            ['faces' => $faces]
        );
        $photo->save();

        return response()->json([
            'faces_detected' => count($faces),
        ]);
    }
}
```

### Antes e Depois

**Antes do Stalker**:
```php
// Código disperso e duplicado
$file = $request->file('image');
$path = $file->store('uploads');

// Criar thumbnail manualmente
$img = Image::make(storage_path("app/{$path}"));
$img->resize(150, 150)->save(storage_path("app/thumbs/{$path}"));

// Extrair metadados manualmente
$exif = exif_read_data(storage_path("app/{$path}"));
```

**Depois do Stalker**:
```php
// Código centralizado e padronizado
$processor = app(ImagineImageProcessor::class);
$path = FileService::saveFile($file->getClientOriginalName(), 'uploads', ['jpg', 'png']);

$processor->open(storage_path("app/{$path['path']}"));
$metadata = $processor->getMetadata();
$thumbnails = $processor->createThumbnails();
$processor->close();
```

**Ganhos**:
- 60% menos código
- Padrão consistente
- Manutenção centralizada
- Testes automatizados
- Documentação única

---

## Guia de Contribuição

### Como Contribuir

1. **Fork** o repositório
2. Crie uma **branch** para sua feature: `git checkout -b feature/nova-funcionalidade`
3. **Commit** suas mudanças: `git commit -m "feat: adiciona nova funcionalidade"`
4. **Push** para a branch: `git push origin feature/nova-funcionalidade`
5. Abra um **Pull Request**

### Padrões de Commit

Utilizamos **Conventional Commits**:

- `feat:` Nova funcionalidade
- `fix:` Correção de bug
- `docs:` Documentação
- `style:` Formatação
- `refactor:` Refatoração
- `test:` Testes
- `chore:` Manutenção

### Convenções de Branch

- `feature/descricao` - Novas funcionalidades
- `fix/descricao` - Correções de bugs
- `hotfix/descricao` - Correções urgentes
- `docs/descricao` - Documentação
- `refactor/descricao` - Refatorações

### Executar Testes Localmente

```bash
# Instalar dependências
composer install

# Executar todos os testes
composer test

# Executar com cobertura
composer test-coverage

# Executar análise estática
composer analyse

# Verificar estilo de código
composer cs

# Corrigir estilo automaticamente
composer cs-fix

# Executar todas as verificações
composer quality
```

### Ferramentas Individuais

```bash
# PHPUnit
./vendor/bin/phpunit

# PHPStan
./vendor/bin/phpstan analyse

# PHPCS
./vendor/bin/phpcs --standard=PSR12 src/

# PHP CS Fixer
./vendor/bin/php-cs-fixer fix

# Psalm
./vendor/bin/psalm
```

### Estrutura de Testes

```
tests/
├── TestCase.php          # Classe base
├── Unit/                 # Testes unitários
│   ├── Services/
│   ├── Managers/
│   └── Models/
└── Feature/              # Testes de integração
    ├── Http/
    └── Processing/
```

### Política de Licença

Este projeto é licenciado sob a **MIT License**. Ao contribuir, você concorda que suas contribuições serão licenciadas sob a mesma licença.

### Contato

- **Email**: help@sierratecnologia.com.br
- **Issues**: [GitHub Issues](https://github.com/sierratecnologia/stalker/issues)
- **Twitter**: [@sierratecnologia](https://twitter.com/sierratecnologia)
- **Slack**: [Canal SierraTecnologia](https://bit.ly/sierratecnologia-slack)

---

## Ferramentas de Qualidade

### Configuração do Ambiente

O projeto utiliza as seguintes ferramentas de qualidade de código:

| Ferramenta | Versão | Propósito |
|------------|--------|-----------|
| PHPUnit | ^9.5 \| ^10.0 | Testes automatizados |
| PHPStan | ^1.10 | Análise estática (nível 5) |
| PHPCS | ^3.7 | Code style (PSR-12) |
| Psalm | ^5.0 | Análise estática adicional |
| PHP CS Fixer | ^3.0 | Formatação automática |

### GitHub Actions

O CI/CD é executado automaticamente em push e pull requests:

```yaml
# Jobs executados
- tests: PHP 8.1, 8.2, 8.3 com Laravel 9, 10, 11
- static-analysis: PHPStan nível 5
- code-style: PHPCS padrão PSR-12
- psalm: Análise estática Psalm
```

### Arquivos de Configuração

- `phpunit.xml` - Configuração do PHPUnit
- `phpstan.neon` - Configuração do PHPStan
- `phpcs.xml` - Regras do PHPCS
- `psalm.xml` - Configuração do Psalm
- `.php-cs-fixer.dist.php` - Regras do PHP CS Fixer

### Executar Localmente

```bash
# Verificação completa (recomendado antes de commits)
composer quality

# Verificações individuais
composer test        # PHPUnit
composer analyse     # PHPStan
composer cs          # PHPCS
composer psalm       # Psalm
composer cs-fix      # Auto-correção
```

### Níveis de Análise

- **PHPStan**: Nível 5 (recomendado para projetos Laravel)
- **Psalm**: Error level 7
- **PHPCS**: PSR-12 com linhas até 120 caracteres

---

## Changelog

Consulte o [CHANGELOG.md](CHANGELOG.md) para histórico completo de versões.

---

## Suporte

Os seguintes canais de suporte estão disponíveis:

- [Chat no Slack](https://bit.ly/sierratecnologia-slack)
- [Email de Suporte](mailto:help@sierratecnologia.com.br)
- [Twitter](https://twitter.com/sierratecnologia)

---

## Vulnerabilidades de Segurança

Se você descobrir uma vulnerabilidade de segurança neste projeto, por favor envie um e-mail para [help@sierratecnologia.com.br](mailto:help@sierratecnologia.com.br). Todas as vulnerabilidades serão tratadas prontamente.

---

## About SierraTecnologia

SierraTecnologia is a software solutions startup, specialized in integrated enterprise solutions for SMEs established in Rio de Janeiro, Brazil since June 2008. We believe that our drive The Value, The Reach, and The Impact is what differentiates us and unleash the endless possibilities of our philosophy through the power of software. We like to call it Innovation At The Speed Of Life. That's how we do our share of advancing humanity.

---

## License

This software is released under [The MIT License (MIT)](LICENSE).

(c) 2008-2024 SierraTecnologia, Some rights reserved.
