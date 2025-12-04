# Sistema de Monitoramento Meteorológico

Aplicação Laravel + Livewire para consumir a API OpenWeatherMap e exibir dados históricos de clima de cidades brasileiras.

## Funcionalidades

- ✅ Consumo automático da API OpenWeatherMap a cada 4 horas
- ✅ Armazenamento de histórico de dados meteorológicos
- ✅ Interface interativa com datatable
- ✅ Ordenação por qualquer coluna
- ✅ Busca em tempo real
- ✅ Filtros por cidade
- ✅ Paginação
- ✅ Exportação para CSV
- ✅ Prevenção de dados duplicados
- ✅ Sistema de logs completo

## Cidades Monitoradas

- São Paulo - SP
- Rio de Janeiro - RJ
- Brasília - DF

## Requisitos

- PHP 8.2 ou superior
- MySQL 5.7 ou superior
- Composer
- Node.js 16+ e NPM
- Conta gratuita na OpenWeatherMap (API Key)

## Instalação

### 1. Clonar o Repositório

```bash
git clone https://github.com/seu-usuario/weather-map.git
cd weather-map
```

### 2. Instalar Dependências PHP

```bash
composer install
```

### 3. Instalar Dependências JavaScript

```bash
npm install
```

### 4. Configurar Ambiente

Copiar arquivo de ambiente:
```bash
cp .env.example .env
```

Configurar banco de dados no `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=weather_map
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

### 5. Obter API Key da OpenWeatherMap

1. Acesse [https://openweathermap.org/api](https://openweathermap.org/api)
2. Crie uma conta gratuita
3. Acesse "API Keys" no dashboard
4. Copie sua API Key
5. Adicione no `.env`:

```env
OPENWEATHERMAP_API_KEY=sua_api_key_aqui
OPENWEATHERMAP_BASE_URL=https://api.openweathermap.org/data/2.5
```

### 6. Gerar Chave da Aplicação

```bash
php artisan key:generate
```

### 7. Executar Migrations

```bash
php artisan migrate
```

### 8. Popular Banco de Dados

```bash
php artisan db:seed
```

### 9. Compilar Assets

```bash
npm run build
```

### 10. Iniciar Servidor

```bash
php artisan serve
```

Acesse: [http://localhost:8000](http://localhost:8000)

## Buscar Dados Meteorológicos

### Busca Manual

Execute o comando para buscar dados da API:

```bash
php artisan weather:fetch
```

### Busca Automática (Desenvolvimento)

Para executar o scheduler em desenvolvimento:

```bash
php artisan schedule:work
```

Este comando mantém o scheduler rodando em foreground, executando `weather:fetch` a cada 4 horas.

### Busca Automática (Produção)

Adicionar ao crontab do servidor:

```bash
crontab -e
```

Adicionar linha:
```
* * * * * cd /caminho/para/seu/projeto && php artisan schedule:run >> /dev/null 2>&1
```

O Laravel gerenciará internamente a execução do comando `weather:fetch` a cada 4 horas.

## Uso da Interface

### Acessar Página de Clima

Após iniciar o servidor, acesse:
```
http://localhost:8000/weather
```

### Funcionalidades Disponíveis

**Busca:**
- Digite qualquer termo no campo de busca
- Busca em tempo real com debounce de 500ms
- Busca em: ID, cidade, temperatura, pressão, umidade, condição, descrição

**Ordenação:**
- Clique no cabeçalho de qualquer coluna
- Primeiro clique: ordem crescente
- Segundo clique: ordem decrescente

**Filtros:**
- Clique em "Filters"
- Selecione uma cidade específica
- Aplique o filtro

**Paginação:**
- Navegue entre páginas usando os botões
- Altere quantidade de itens por página (10, 25, 50, 100)

**Exportação:**
- Clique em "Exportar CSV"
- Download automático com dados filtrados/ordenados
- Nome do arquivo: `weather-records-YYYY-MM-DD-HHMMSS.csv`

**Seleção de Colunas:**
- Clique em "Columns"
- Marque/desmarque colunas para ocultar/exibir

## Estrutura do Banco de Dados

### Tabela: `cities`

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | bigint | ID único |
| name | varchar | Nome da cidade |
| state | varchar(2) | UF |
| latitude | decimal(10,7) | Latitude |
| longitude | decimal(10,7) | Longitude |
| created_at | timestamp | Data de criação |
| updated_at | timestamp | Data de atualização |

**Índices:**
- PRIMARY KEY (id)
- UNIQUE (name, state)

### Tabela: `weather_records`

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | bigint | ID único |
| city_id | bigint | FK para cities |
| temperature | decimal(5,2) | Temperatura em °C |
| feels_like | decimal(5,2) | Sensação térmica em °C |
| temp_min | decimal(5,2) | Temperatura mínima em °C |
| temp_max | decimal(5,2) | Temperatura máxima em °C |
| pressure | int | Pressão atmosférica em hPa |
| humidity | int | Umidade relativa em % |
| weather_main | varchar | Condição principal |
| weather_description | varchar | Descrição detalhada |
| weather_icon | varchar | Código do ícone |
| wind_speed | decimal(5,2) | Velocidade do vento em m/s |
| wind_deg | int | Direção do vento em graus |
| clouds | int | Nebulosidade em % |
| recorded_at | timestamp | Data/hora do registro pela API |
| created_at | timestamp | Data de criação no banco |
| updated_at | timestamp | Data de atualização |

**Índices:**
- PRIMARY KEY (id)
- FOREIGN KEY (city_id) REFERENCES cities(id) ON DELETE CASCADE
- UNIQUE (city_id, recorded_at) - Previne duplicatas
- INDEX (recorded_at)
- INDEX (city_id, recorded_at)

## Arquitetura do Projeto

O projeto segue boas práticas de arquitetura Laravel:

### Repository Pattern
- **Interfaces:** `app/Repositories/Contracts/`
- **Implementações:** `app/Repositories/`
- Abstração de acesso a dados

### Service Layer
- **Services:** `app/Services/`
- Lógica de negócio isolada
- `OpenWeatherMapService` - Consome API
- `WeatherService` - Orquestra operações

### DTOs (Data Transfer Objects)
- **DTOs:** `app/DTOs/`
- `WeatherDataDTO` - Transforma dados da API

### Models
- **Models:** `app/Models/`
- `City` - Cidades monitoradas
- `WeatherRecord` - Registros meteorológicos

### Livewire Components
- **Components:** `app/Livewire/`
- `WeatherRecordsTable` - Datatable interativo

### Commands
- **Commands:** `app/Console/Commands/`
- `FetchWeatherDataCommand` - Busca dados da API

## Comandos Úteis

### Desenvolvimento

```bash
# Limpar caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Verificar rotas
php artisan route:list

# Verificar comandos agendados
php artisan schedule:list

# Executar scheduler (desenvolvimento)
php artisan schedule:work

# Ver logs em tempo real
tail -f storage/logs/laravel.log
```

### Testes

```bash
# Buscar dados manualmente
php artisan weather:fetch

# Acessar Tinker
php artisan tinker

# Verificar registros no banco
php artisan tinker
>>> App\Models\WeatherRecord::count()
>>> App\Models\City::all()
```

## Logs

Os logs são armazenados em `storage/logs/laravel.log` e incluem:

- Requisições à API OpenWeatherMap
- Registros criados/duplicados
- Erros de conexão ou API
- Execução de comandos agendados

## Segurança

- ✅ API Key armazenada em `.env` (nunca no código)
- ✅ Mass Assignment Protection nos models
- ✅ Validação de dados da API
- ✅ Tratamento de erros e exceções
- ✅ Logs de todas as operações

## Performance

- ✅ Eager Loading (`with('city')`) previne N+1 queries
- ✅ Índices no banco para consultas rápidas
- ✅ Constraint UNIQUE previne duplicatas
- ✅ Paginação de resultados
- ✅ Debounce na busca (500ms)

## Troubleshooting

### Erro: "API Key inválida"
- Verifique se a API Key está correta no `.env`
- Execute `php artisan config:clear`
- API Keys podem levar alguns minutos para ativar

### Erro: "SQLSTATE[HY000] [1045]"
- Verifique credenciais do banco no `.env`
- Certifique-se que o banco de dados existe
- Verifique permissões do usuário MySQL

### Tabela não carrega dados
- Execute `php artisan weather:fetch` para buscar dados
- Verifique logs: `tail -f storage/logs/laravel.log`

### Schedule não executa
- Em produção: verifique crontab (`crontab -l`)
- Em desenvolvimento: use `php artisan schedule:work`

## Tecnologias Utilizadas

- **Backend:** Laravel 11.x
- **Frontend:** Livewire 3.x, Flux UI, TailwindCSS
- **Datatable:** Laravel Livewire Tables
- **HTTP Client:** Guzzle
- **Banco de Dados:** MySQL
- **API Externa:** OpenWeatherMap API
