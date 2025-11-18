# SierraTecnologia Stalker

**SierraTecnologia Stalker** - Biblioteca completa para gerenciamento de midia, arquivos e imagens em aplicacoes Laravel.

[![Packagist](https://img.shields.io/packagist/v/sierratecnologia/stalker.svg?label=Packagist&style=flat-square)](https://packagist.org/packages/sierratecnologia/stalker)
[![Scrutinizer Code Quality](https://img.shields.io/scrutinizer/g/sierratecnologia/stalker.svg?label=Scrutinizer&style=flat-square)](https://scrutinizer-ci.com/g/sierratecnologia/stalker/)
[![CI](https://github.com/sierratecnologia/stalker/actions/workflows/ci.yml/badge.svg)](https://github.com/sierratecnologia/stalker/actions/workflows/ci.yml)
[![StyleCI](https://styleci.io/repos/60968880/shield)](https://styleci.io/repos/60968880)
[![License](https://img.shields.io/packagist/l/sierratecnologia/stalker.svg?label=License&style=flat-square)](https://github.com/sierratecnologia/stalker/blob/master/LICENSE)


---

## Sumario

- [Introducao](#introducao)
- [Instalacao](#instalacao)
- [Arquitetura e Estrutura Interna](#arquitetura-e-estrutura-interna)
- [Principais Componentes e Responsabilidades](#principais-componentes-e-responsabilidades)
- [Uso Pratico](#uso-pratico)
- [Integracao com o Ecossistema SierraTecnologia](#integracao-com-o-ecossistema-sierratecnologia)
- [Extensao e Customizacao](#extensao-e-customizacao)
- [Exemplos Reais](#exemplos-reais)
- [Guia de Contribuicao](#guia-de-contribuicao)
- [Ferramentas de Qualidade](#ferramentas-de-qualidade)

---

## Introducao

### O que e a biblioteca Stalker

O **Stalker** e uma biblioteca PHP desenvolvida pela SierraTecnologia para gerenciamento completo de midia e arquivos em aplicacoes Laravel. A biblioteca oferece uma solucao integrada para manipulacao de imagens, videos, albuns fotograficos e sistemas de arquivos distribuidos.

### Objetivo e filosofia do projeto

O Stalker foi desenvolvido com o objetivo de:

- **Unificar** o gerenciamento de midia em um unico pacote coeso
- **Simplificar** operacoes complexas de manipulacao de imagens e videos
- **Integrar** multiplos sistemas de armazenamento (local, Google Drive, Dropbox, SFTP)
- **Padronizar** o tratamento de arquivos em todas as aplicacoes da SierraTecnologia

### Beneficios de uso

- **Processamento automatizado de imagens**: Redimensionamento, criacao de thumbnails, deteccao facial
- **Suporte a multiplos storage**: Integracao nativa com Flysystem e seus adaptadores
- **Codificacao de video**: Suporte a Zencoder e outros provedores de encoding
- **Gerenciamento de albuns**: Sistema completo para galerias e colecoes de fotos
- **Integracao Laravel**: Service Provider, Facades e configuracoes publicaveis

### Como se encaixa no ecossistema SierraTecnologia

O Stalker e um componente fundamental do ecossistema SierraTecnologia, integrando-se com:

- **Pedreiro**: Framework base de modelos
- **Siravel**: Integracao com posts e blog
- **Locaravel**: Localizacao geografica de midias
- **Tracking**: Rastreamento de arquivos e modificacoes

---

## Instalacao

### Requisitos minimos

- PHP >= 7.4 (recomendado PHP 8.0+)
- Laravel >= 7.0 (compativel com 8.x, 9.x, 10.x)
- Extensoes PHP: GD, Imagick, Exif, FileInfo

### Instalacao via Composer

```bash
composer require sierratecnologia/stalker
```

### Publicacao de configuracoes

```bash
# Publicar todas as configuracoes
php artisan vendor:publish --provider="Stalker\StalkerProvider"

# Ou publicar configuracoes especificas
php artisan vendor:publish --tag=sitec-config
php artisan vendor:publish --tag=sitec-views
```

### Arquivos de configuracao publicados

- `config/sitec/stalker.php` - Configuracoes gerais do Stalker
- `config/encode.php` - Configuracoes de encoding de video
- `config/image.php` - Configuracoes de processamento de imagem
- `config/imagecache.php` - Configuracoes de cache de imagens
- `config/media-library.php` - Configuracoes da biblioteca de midia
- `config/mime.php` - Mapeamento de tipos MIME

### Registro do Service Provider

O Stalker utiliza auto-discovery do Laravel. Caso necessario, registre manualmente:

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

### Descricao dos diretorios principais

```
src/
├── Builders/           # Query builders customizados (PhotoBuilder, ThumbnailBuilder)
├── Console/            # Comandos Artisan
│   └── Commands/       # Implementacoes dos comandos
├── Contracts/          # Interfaces e contratos (PhotoManager, ImageProcessor, Photator)
├── Elements/           # Elementos de processamento (VideoEncoder)
├── Events/             # Eventos do sistema (MediaFileAdded)
├── Exceptions/         # Excecoes customizadas
├── Facades/            # Laravel Facades (Stalker, Images)
├── Http/
│   ├── Controllers/    # Controladores web e admin
│   ├── Policies/       # Policies de autorizacao
│   ├── Requests/       # Form Requests
│   └── Resources/      # API Resources
├── Managers/           # Gerenciadores de dominio (ARPhotoManager, PhotoValidator)
├── Models/             # Modelos Eloquent
├── Observers/          # Observers de eventos Eloquent
├── Processing/         # Processadores (FaceDetector, NewPhoto, NewFile)
├── Providers/          # Service Providers adicionais
├── Repositories/       # Repositorios de dados
├── Services/           # Servicos de aplicacao
├── Template/           # Templates e providers de encoding
├── Traits/             # Traits reutilizaveis
├── Utils/              # Utilitarios
└── ValueObjects/       # Value Objects (ImageMetadata)
```

### Padroes arquiteturais adotados

O Stalker implementa os seguintes padroes:

1. **Repository Pattern**: Encapsulamento do acesso a dados em `FileRepository` e `ImageRepository`
2. **Service Layer**: Logica de negocio em `StalkerService`, `MediaService`, `FileService`
3. **Builder Pattern**: Query builders especializados como `PhotoBuilder`
4. **Observer Pattern**: Observers para eventos de modelo em `Observers/Encoding`
5. **Facade Pattern**: Acesso simplificado via `Stalker` facade

### Comunicacao entre camadas

```
Controllers → Services → Repositories/Models → Database
     ↓
  Requests    Managers    Builders
     ↓           ↓
  Resources  Processing
```

### Convencoes e boas praticas

- **Namespaces**: `Stalker\{Camada}\{Classe}`
- **Modelos**: Herdam de `Pedreiro\Models\Base`
- **Traits**: Usados para funcionalidades reutilizaveis (`HasPhoto`, `HasImages`, `Encodable`)
- **Configuracoes**: Centralizadas em `config/sitec/stalker.php`

---

## Principais Componentes e Responsabilidades

### Models

#### Photo (`Stalker\Models\Photo`)

Modelo principal para gerenciamento de fotografias:

```php
use Stalker\Models\Photo;

// Criar nova foto
$photo = Photo::create([
    'created_by_user_id' => auth()->id(),
    'path' => 'photos/minha-foto.jpg',
]);

// Carregar relacoes
$photo->loadEntityRelations();

// Converter para entity
$entity = $photo->toEntity();

// Relacionamentos
$photo->thumbnails;     // Collection de thumbnails
$photo->location;       // Localizacao geografica
$photo->createdByUser;  // Usuario criador
$photo->album;          // Album associado
$photo->posts;          // Posts relacionados
```

#### Album (`Stalker\Models\Album`)

Gerenciamento de albuns e galerias:

```php
use Stalker\Models\Album;

$album = Album::create([
    'name' => 'Meu Album',
    'description' => 'Descricao do album',
]);

// Adicionar fotos ao album
$album->photos()->attach($photoIds);
```

#### Media (`Stalker\Models\Media`)

Modelo generico para arquivos de midia.

### Services

#### MediaService (`Stalker\Services\MediaService`)

Servico principal para operacoes de midia:

```php
use Stalker\Services\MediaService;

$mediaService = app(MediaService::class);

// Listar arquivos de uma pasta
$files = $mediaService->files('uploads/images');

// Upload de arquivo
$result = $mediaService->upload(
    $request->file('image'),
    json_encode(['thumbnails' => [['name' => 'thumb', 'width' => 150]]]),
    'uploads/images'
);

// Criar nova pasta
$mediaService->new_folder('uploads/nova-pasta');

// Mover arquivos
$mediaService->move('origem/', 'destino/', $files);

// Deletar arquivos
$mediaService->delete('pasta/', $files);

// Crop de imagem
$mediaService->crop(false, $x, $y, $height, $width, 'path/', 'image.jpg');
```

#### FileService (`Stalker\Services\FileService`)

Servico para operacoes basicas de arquivos.

### Processing

#### FaceDetector (`Stalker\Processing\FaceDetector`)

Deteccao facial em imagens:

```php
use Stalker\Processing\FaceDetector;

$detector = new FaceDetector();

// Detectar face em arquivo
if ($detector->faceDetect('caminho/para/imagem.jpg')) {
    // Face detectada
    $faceData = $detector->getFace();
    // ['x' => 100, 'y' => 50, 'w' => 200]

    // Extrair face para arquivo
    $detector->cropFaceToJpeg('face-extraida.jpg');
}

// Obter dados em JSON
$json = $detector->toJson();
```

### Traits

#### HasPhoto

Adiciona funcionalidade de foto a qualquer modelo:

```php
use Stalker\Traits\HasPhoto;

class User extends Model
{
    use HasPhoto;

    // Agora o User tem metodos para gerenciar fotos
}
```

#### HasImages

Para modelos com multiplas imagens:

```php
use Stalker\Traits\HasImages;

class Product extends Model
{
    use HasImages;

    // Metodos para galeria de imagens
}
```

#### Encodable

Para modelos que precisam de encoding de video:

```php
use Stalker\Traits\Encodable;

class Video extends Model
{
    use Encodable;

    // Funcionalidade de encoding
}
```

---

## Uso Pratico

### Configuracao basica

```php
// config/sitec/stalker.php
return [
    'disk' => env('FILESYSTEM_DRIVER', 'public'),
    'thumbnails' => [
        ['name' => 'small', 'width' => 150],
        ['name' => 'medium', 'width' => 300],
        ['name' => 'large', 'width' => 600],
    ],
];
```

### Upload de imagem com thumbnails

```php
use Stalker\Services\MediaService;
use Illuminate\Http\Request;

class ImageController extends Controller
{
    protected $mediaService;

    public function __construct(MediaService $mediaService)
    {
        $this->mediaService = $mediaService;
    }

    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:10240',
        ]);

        $details = json_encode([
            'thumbnails' => [
                ['name' => 'thumb', 'width' => 150, 'type' => 'fit'],
                ['name' => 'medium', 'width' => 400, 'type' => 'resize'],
            ],
            'quality' => 85,
        ]);

        $result = $this->mediaService->upload(
            $request->file('image'),
            $details,
            'uploads/images'
        );

        if ($result['success']) {
            return response()->json([
                'message' => 'Upload realizado com sucesso',
                'path' => $result['path'],
            ]);
        }

        return response()->json([
            'error' => $result['message'],
        ], 422);
    }
}
```

### Criacao de album com fotos

```php
use Stalker\Models\PhotoAlbum;
use Stalker\Models\Photo;

class AlbumController extends Controller
{
    public function create(Request $request)
    {
        // Criar album
        $album = PhotoAlbum::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        // Adicionar fotos existentes
        if ($request->has('photo_ids')) {
            $album->photos()->attach($request->photo_ids);
        }

        return $album->load('photos');
    }

    public function addPhoto(PhotoAlbum $album, Request $request)
    {
        $photo = Photo::create([
            'created_by_user_id' => auth()->id(),
            'path' => $request->path,
        ]);

        $album->photos()->attach($photo->id);

        return $photo;
    }
}
```

### Processamento de imagem com deteccao facial

```php
use Stalker\Processing\FaceDetector;
use Stalker\Models\Photo;

class PhotoProcessor
{
    public function processWithFaceDetection(Photo $photo)
    {
        $detector = new FaceDetector();
        $fullPath = storage_path('app/public/' . $photo->path);

        if ($detector->faceDetect($fullPath)) {
            $face = $detector->getFace();

            // Salvar metadata da face
            $photo->metadata = array_merge($photo->metadata ?? [], [
                'face_detected' => true,
                'face_position' => $face,
            ]);
            $photo->save();

            // Criar thumbnail focada na face
            $detector->cropFaceToJpeg(
                storage_path('app/public/faces/' . $photo->id . '.jpg')
            );
        }

        return $photo;
    }
}
```

### Integracao com Google Drive

```php
// config/filesystems.php
'disks' => [
    'google' => [
        'driver' => 'google',
        'clientId' => env('GOOGLE_DRIVE_CLIENT_ID'),
        'clientSecret' => env('GOOGLE_DRIVE_CLIENT_SECRET'),
        'refreshToken' => env('GOOGLE_DRIVE_REFRESH_TOKEN'),
        'folderId' => env('GOOGLE_DRIVE_FOLDER_ID'),
    ],
],

// Uso
use Illuminate\Support\Facades\Storage;

Storage::disk('google')->put('arquivo.jpg', $contents);
$files = Storage::disk('google')->files('pasta/');
```

---

## Integracao com o Ecossistema SierraTecnologia

### Integracao com outros modulos

O Stalker integra-se nativamente com:

#### Siravel (Blog/CMS)

```php
use Siravel\Models\Blog\Post;
use Stalker\Models\Photo;

// Posts podem ter fotos associadas
$post = Post::find(1);
$post->photos; // Collection de fotos via pivot table
```

#### Locaravel (Geolocalizacao)

```php
use Locaravel\Models\Localization;

// Fotos com localizacao
$photo = Photo::with('location')->find(1);
$photo->location->latitude;
$photo->location->longitude;
```

#### Tracking (Rastreamento)

O Stalker utiliza `Tracking\TrackingProvider` para monitoramento de alteracoes em arquivos.

### Padroes de versionamento

A SierraTecnologia segue o **Versionamento Semantico (SemVer)**:

- **MAJOR**: Mudancas incompativeis na API
- **MINOR**: Novas funcionalidades compativeis
- **PATCH**: Correcoes de bugs compativeis

### Pipelines CI/CD

O Stalker utiliza GitHub Actions para:

- Testes automatizados em multiplas versoes PHP/Laravel
- Analise estatica (PHPStan, Psalm)
- Verificacao de estilo (PHPCS, PHP-CS-Fixer)
- Cobertura de codigo

---

## Extensao e Customizacao

### Adicionar novo storage adapter

```php
// app/Providers/CustomStorageServiceProvider.php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use League\Flysystem\Filesystem;
use Illuminate\Support\Facades\Storage;

class CustomStorageServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Storage::extend('custom', function ($app, $config) {
            $adapter = new CustomAdapter($config);
            return new Filesystem($adapter);
        });
    }
}
```

### Estender modelo Photo

```php
// app/Models/CustomPhoto.php
namespace App\Models;

use Stalker\Models\Photo as BasePhoto;

class CustomPhoto extends BasePhoto
{
    protected $fillable = [
        'created_by_user_id',
        'path',
        'custom_field',
    ];

    public function customRelation()
    {
        return $this->hasMany(CustomModel::class);
    }
}
```

### Criar processador customizado

```php
// app/Processing/CustomImageProcessor.php
namespace App\Processing;

use Stalker\Contracts\ImageProcessor;

class CustomImageProcessor implements ImageProcessor
{
    public function process($image)
    {
        // Logica customizada de processamento
        return $processedImage;
    }
}

// Registrar no container
$this->app->bind(ImageProcessor::class, CustomImageProcessor::class);
```

### Adicionar novo encoding provider

```php
// app/Template/EncodingProviders/CustomEncoder.php
namespace App\Template\EncodingProviders;

use Stalker\Template\EncodingProviders\EncodingProvider;

class CustomEncoder extends EncodingProvider
{
    public function encode($input, $options = [])
    {
        // Implementacao do encoding customizado
    }
}
```

### Boas praticas para compatibilidade futura

1. **Use interfaces**: Sempre programe para interfaces, nao implementacoes
2. **Injete dependencias**: Evite instanciar classes diretamente
3. **Eventos**: Use eventos para extensibilidade
4. **Configuracoes**: Externalize valores em arquivos de configuracao

---

## Exemplos Reais

### Caso de uso: Galeria de produtos

```php
// Modelo Product com galeria
class Product extends Model
{
    use HasImages;

    public function gallery()
    {
        return $this->hasMany(ProductImage::class)->orderBy('order');
    }

    public function mainImage()
    {
        return $this->gallery()->where('is_main', true)->first();
    }
}

// Controller
class ProductGalleryController extends Controller
{
    public function upload(Product $product, Request $request)
    {
        $mediaService = app(MediaService::class);

        foreach ($request->file('images') as $index => $image) {
            $result = $mediaService->upload(
                $image,
                json_encode([
                    'thumbnails' => [
                        ['name' => 'thumb', 'width' => 100],
                        ['name' => 'display', 'width' => 800],
                    ],
                ]),
                "products/{$product->id}"
            );

            if ($result['success']) {
                $product->gallery()->create([
                    'path' => $result['path'],
                    'order' => $index,
                    'is_main' => $index === 0,
                ]);
            }
        }

        return $product->load('gallery');
    }
}
```

### Caso de uso: Sistema de avatar com deteccao facial

```php
class AvatarService
{
    protected $mediaService;
    protected $faceDetector;

    public function __construct(MediaService $mediaService)
    {
        $this->mediaService = $mediaService;
        $this->faceDetector = new FaceDetector();
    }

    public function updateAvatar(User $user, $uploadedFile)
    {
        // Upload original
        $result = $this->mediaService->upload(
            $uploadedFile,
            json_encode(['quality' => 90]),
            "avatars/{$user->id}"
        );

        if (!$result['success']) {
            throw new \Exception($result['message']);
        }

        $fullPath = storage_path('app/public/' . $result['path']);

        // Detectar e recortar face
        if ($this->faceDetector->faceDetect($fullPath)) {
            $avatarPath = "avatars/{$user->id}/avatar.jpg";
            $this->faceDetector->cropFaceToJpeg(
                storage_path('app/public/' . $avatarPath)
            );

            $user->avatar_path = $avatarPath;
        } else {
            $user->avatar_path = $result['path'];
        }

        $user->save();

        return $user;
    }
}
```

### Beneficios observados

**Antes do Stalker:**
- Codigo duplicado em multiplos projetos
- Inconsistencia no tratamento de imagens
- Dificuldade de manutencao
- Integracao manual com storage providers

**Depois do Stalker:**
- Codigo unificado e reutilizavel
- Processamento padronizado
- Manutencao centralizada
- Integracao automatica com multiplos storages

---

## Guia de Contribuicao

### Como contribuir

1. Fork o repositorio
2. Crie uma branch para sua feature (`git checkout -b feature/minha-feature`)
3. Commit suas alteracoes (`git commit -m 'Adiciona minha feature'`)
4. Push para a branch (`git push origin feature/minha-feature`)
5. Abra um Pull Request

### Padroes de commit

Siga o padrao Conventional Commits:

```
tipo(escopo): descricao

[corpo opcional]

[rodape opcional]
```

Tipos: `feat`, `fix`, `docs`, `style`, `refactor`, `test`, `chore`

### Convencoes de branch

- `feature/descricao` - Nova funcionalidade
- `fix/descricao` - Correcao de bug
- `docs/descricao` - Documentacao
- `refactor/descricao` - Refatoracao

### Executando testes localmente

```bash
# Instalar dependencias
composer install

# Executar testes
composer test
# ou
vendor/bin/phpunit

# Testes com cobertura
composer test-coverage

# Analise estatica
composer analyse

# Verificar estilo de codigo
composer cs

# Corrigir estilo automaticamente
composer cs-fix
```

### Politica de licenca

Este projeto e licenciado sob a MIT License. Veja [LICENSE](LICENSE) para detalhes.

### Contato

- **Email**: help@sierratecnologia.com.br
- **Issues**: https://github.com/sierratecnologia/stalker/issues
- **Slack**: https://bit.ly/sierratecnologia-slack

---

## Ferramentas de Qualidade

### GitHub Actions CI

O projeto utiliza GitHub Actions com os seguintes jobs:

- **Tests**: PHPUnit em PHP 8.0, 8.1, 8.2 com Laravel 8.x, 9.x, 10.x
- **Code Quality**: PHPStan (nivel 5) e PHPCS (PSR-12)
- **Psalm**: Analise estatica nivel 7
- **PHP CS Fixer**: Verificacao de estilo

### Execucao local das ferramentas

```bash
# PHPUnit - Testes
vendor/bin/phpunit

# PHPStan - Analise estatica
vendor/bin/phpstan analyse

# PHPCS - Verificacao de estilo PSR-12
vendor/bin/phpcs --standard=PSR12 src/

# PHP CS Fixer - Correcao automatica
vendor/bin/php-cs-fixer fix

# Psalm - Analise estatica adicional
vendor/bin/psalm
```

### Configuracoes

- `phpunit.xml` - Configuracao PHPUnit
- `phpstan.neon` - Configuracao PHPStan (nivel 5)
- `phpcs.xml` - Configuracao PHPCS (PSR-12)
- `.php-cs-fixer.php` - Configuracao PHP CS Fixer
- `psalm.xml` - Configuracao Psalm (nivel 7)

---

## Changelog

Consulte o [Changelog](CHANGELOG.md) para o historico completo do projeto.


## Support

Os seguintes canais de suporte estao disponiveis:

- [Chat no Slack](https://bit.ly/sierratecnologia-slack)
- [Ajuda por Email](mailto:help@sierratecnologia.com.br)
- [Siga no Twitter](https://twitter.com/sierratecnologia)


## Contributing & Protocols

Obrigado por considerar contribuir para este projeto! O guia de contribuicao pode ser encontrado em [CONTRIBUTING.md](CONTRIBUTING.md).

Relatorios de bugs, solicitacoes de recursos e pull requests sao muito bem-vindos.

- [Versionamento](CONTRIBUTING.md#versioning)
- [Pull Requests](CONTRIBUTING.md#pull-requests)
- [Padroes de Codigo](CONTRIBUTING.md#coding-standards)
- [Solicitacoes de Recursos](CONTRIBUTING.md#feature-requests)
- [Git Flow](CONTRIBUTING.md#git-flow)


## Security Vulnerabilities

Se voce descobrir uma vulnerabilidade de seguranca neste projeto, envie um e-mail para [help@sierratecnologia.com.br](mailto:help@sierratecnologia.com.br). Todas as vulnerabilidades de seguranca serao tratadas prontamente.


## About SierraTecnologia

SierraTecnologia is a software solutions startup, specialized in integrated enterprise solutions for SMEs established in Rio de Janeiro, Brazil since June 2008. We believe that our drive The Value, The Reach, and The Impact is what differentiates us and unleash the endless possibilities of our philosophy through the power of software. We like to call it Innovation At The Speed Of Life. That's how we do our share of advancing humanity.


## License

This software is released under [The MIT License (MIT)](LICENSE).

(c) 2008-2024 SierraTecnologia, Some rights reserved.
