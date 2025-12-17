# TODO List - IA Conversacional Manager Personal

## Setup Inicial

- [x] **setup-1**: Buscar documentación online de LLPhant para verificar cambios más actualizados, luego instalar y configurar LLPhant para Laravel con soporte para OpenAI (composer require, verificar paquete correcto)
- [ ] **setup-2**: Configurar variable de entorno OPENAI_API_KEY en .env (el usuario la proporcionará)
- [x] **setup-3**: Crear migración para instalar y habilitar extensión pgvector en PostgreSQL (CREATE EXTENSION IF NOT EXISTS vector;)
- [x] ~~**setup-4**: Verificar versión de PostgreSQL~~ (cancelada)

## Base de Datos

- [x] **db-1**: Crear migración para tabla messages (id, user_id, role enum 'user'|'assistant', content text, context_frame_id FK nullable, created_at, updated_at)
- [x] **db-2**: Crear migración para tabla context_frames (id, user_id FK, status enum 'closed', embedding vector(1536), summary text, messages_json jsonb nullable, value_score float nullable, message_count int default 0, created_at, updated_at)
- [x] **db-3**: Crear migración para tabla context_frame_message pivot (id, context_frame_id FK, message_id FK, order int, created_at, updated_at)
- [x] **db-4**: Crear migración para tabla conversation_sessions (id, user_id FK, last_message_at timestamp, messages_without_frame_count int default 0, is_being_processed boolean default false, created_at, updated_at)
- [x] **db-5**: Crear migración para tabla pillars (id, user_id FK, parent_id FK nullable, name string, slug string, type enum 'category'|'person'|'project'|'custom', description text nullable, created_at, updated_at)
- [x] **db-6**: Crear migración para tabla context_frame_pillar pivot (id, context_frame_id FK, pillar_id FK, relevance_score float nullable, created_at, updated_at)
- [x] **db-7**: Crear índices HNSW para búsqueda vectorial en context_frames.embedding (CREATE INDEX ON context_frames USING hnsw (embedding vector_cosine_ops))
- [x] **db-8**: Crear índices para optimizar consultas (user_id en todas las tablas, (user_id, slug) unique en pillars, (parent_id) en pillars para jerarquía, (context_frame_id, pillar_id) unique en pivot, (context_frame_id, order) en pivot, last_message_at en conversation_sessions)

## Modelos Eloquent

- [x] **models-1**: Crear modelo Message con relaciones (user, contextFrame) y métodos helper
- [x] **models-2**: Crear modelo ContextFrame con relaciones (user, messages many-to-many, pillars many-to-many), scopes (closed)
- [x] **models-3**: Crear modelo ConversationSession con relaciones (user) y métodos para tracking de inactividad
- [x] **models-4**: Crear modelo Pillar con relaciones (user, parent, children recursivo, contextFrames many-to-many), métodos para obtener path completo, y scopes para jerarquía

## Domain Layer (Lógica de Negocio Pura)

### Value Objects

- [x] **domain-1**: Crear ValueObject Summary (content, languageStyle, validación de primera persona)
- [x] **domain-2**: Crear ValueObject Embedding (array de números, conversión a formato PostgreSQL vector)
- [x] **domain-3**: Crear ValueObject ValueEvaluationResult (hasValue, score, reason, topics)

### Domain Services (Lógica de Negocio)

- [x] **domain-4**: Crear ConversationValueEvaluator (evalúa si conversación tiene valor usando filtro rápido + LLM, retorna ValueEvaluationResult)
- [x] **domain-5**: Crear SummaryGenerator (genera summary en primera persona preservando lenguaje del usuario, retorna Summary ValueObject)
- [x] **domain-6**: Crear PillarAssigner (analiza mensajes con LLM para identificar pilares, crea pilares dinámicamente si no existen, asigna frame a múltiples pilares)
- [x] **domain-7**: Crear PillarHierarchyManager (maneja jerarquías de pilares, normalización de slugs, creación de paths)

### Repository Interfaces (Contratos)

- [x] **domain-8**: Crear MessageRepositoryInterface (save, findByUserId, findUnframed)
- [x] **domain-9**: Crear ContextFrameRepositoryInterface (create, findBySimilarity, findByPillar, findClosed)
- [x] **domain-10**: Crear PillarRepositoryInterface (create, findBySlug, findChildren, findTree)
- [x] **domain-11**: Crear ConversationSessionRepositoryInterface (updateOrCreate, findInactive, markAsProcessing)

## Application Layer (Casos de Uso / Orquestación)

### Use Cases

- [x] **application-1**: Crear SendMessageUseCase (recibe mensaje, guarda en messages sin frame, actualiza conversation_session, retorna respuesta del LLM)
- [x] **application-2**: Crear EvaluateConversationUseCase (evalúa valor con ConversationValueEvaluator, genera summary con SummaryGenerator, genera embedding, crea frame con repository, asigna pilares con PillarAssigner)
- [x] **application-3**: Crear GetConversationHistoryUseCase (obtiene mensajes de usuario, retorna historial)
- [x] **application-4**: Crear SearchFramesUseCase (busca frames por similitud usando RAG, opcionalmente filtra por pilar)
- [x] **application-5**: Crear InitializeUserPillarsUseCase (crea pilares base para nuevo usuario: Finanzas, Trabajo, Estudios, Familia, Amistades, Salud, Hobbies)
- [x] **application-6**: Crear GetPillarTreeUseCase (obtiene árbol jerárquico completo de pilares de un usuario)
- [x] **application-7**: Crear GetFramesByPillarUseCase (obtiene frames asignados a un pilar específico)
- [x] **application-8**: Crear GenerateProactiveSuggestionsUseCase (analiza context_frames y pilares, genera sugerencias proactivas)

## Infrastructure Layer (Implementaciones Técnicas)

### Repository Implementations

- [x] **infrastructure-1**: Crear EloquentMessageRepository (implementa MessageRepositoryInterface usando Eloquent)
- [x] **infrastructure-2**: Crear EloquentContextFrameRepository (implementa ContextFrameRepositoryInterface, búsqueda vectorial con pgvector)
- [x] **infrastructure-3**: Crear EloquentPillarRepository (implementa PillarRepositoryInterface, manejo de jerarquías)
- [x] **infrastructure-4**: Crear EloquentConversationSessionRepository (implementa ConversationSessionRepositoryInterface)

### LLM Services (Implementaciones)

- [x] **infrastructure-5**: Crear EmbeddingGeneratorInterface (contrato para generar embeddings)
- [x] **infrastructure-6**: Crear OpenAIEmbeddingGenerator (implementa EmbeddingGeneratorInterface usando LLPhant OpenAI3SmallEmbeddingGenerator)
- [x] **infrastructure-7**: Crear ChatServiceInterface (contrato para chat con LLM)
- [x] **infrastructure-8**: Crear OpenAIChatService (implementa ChatServiceInterface usando LLPhant/OpenAI)
- [x] **infrastructure-9**: Crear PromptServiceInterface (contrato para ejecutar prompts con LLM)
- [x] **infrastructure-10**: Crear OpenAIPromptService (implementa PromptServiceInterface, maneja Structured Output)

### Vector Search Services

- [x] **infrastructure-11**: Crear VectorSearchInterface (contrato para búsqueda semántica)
- [x] **infrastructure-12**: Crear PgVectorSearchService (implementa VectorSearchInterface usando pgvector con índices HNSW)

### Service Provider / Dependency Injection

- [x] **infrastructure-13**: Crear AppServiceProvider o DomainServiceProvider para bindings de interfaces a implementaciones (repositorios, servicios LLM, vector search)

## Jobs/Queues

- [x] **jobs-1**: Crear job EvaluateConversationFramesJob (scheduled cada 5 minutos) para evaluar conversaciones con inactividad > 10 minutos, usar EvaluateConversationUseCase, evitar procesamiento duplicado con is_being_processed
- [x] **jobs-2**: Crear job InitializeUserPillarsJob para ejecutar InitializeUserPillarsUseCase al registrar nuevo usuario
- [x] **jobs-3**: Crear job GenerateProactiveSuggestionsJob para ejecutar GenerateProactiveSuggestionsUseCase periódicamente

## Controllers (Presentation Layer)

- [x] **controllers-1**: Crear ChatController con método chat() que usa SendMessageUseCase, soporte para streaming
- [x] **controllers-2**: Crear ChatController método history() que usa GetConversationHistoryUseCase
- [x] **controllers-3**: Crear PillarController método index() que usa GetPillarTreeUseCase
- [x] **controllers-4**: Crear PillarController método show() que usa GetFramesByPillarUseCase
- [x] **controllers-5**: Crear SearchController método search() que usa SearchFramesUseCase
- [x] **routes-1**: Definir rutas API para chat (POST /api/chat, GET /api/chat/history), pilares (GET /api/pillars, GET /api/pillars/{id}/frames), búsqueda (POST /api/search)
- [x] **routes-2**: Configurar middleware de autenticación para todas las rutas API

## Validación

- [x] **validation-1**: Crear ChatRequest FormRequest con validación para mensajes de chat

## Prompts y LLM

- [x] **prompts-1**: Crear sistema de prompts estructurados para el LLM (system prompt que defina el rol de manager personal)
- [ ] **prompts-2**: Crear prompt template para extracción estructurada de información (Structured Output schema con intenciones y entidades)
- [x] **prompts-3**: Crear prompt template para generar summary en primera persona preservando lenguaje del usuario (como si fuera el usuario recordando su propia conversación, mantener expresiones exactas)
- [x] **prompts-4**: Crear prompt template para evaluar valor de conversación (Structured Output con has_value, value_score, reason, topics, contains_actionable_info)
- [x] **prompts-5**: Crear prompt template para análisis de pilares (Structured Output que identifica categorías principales, entidades como personas/proyectos, conceptos como deudas/preferencias, y estructura jerárquica completa de pilares donde debe estar el frame)
- [x] **prompts-6**: Crear prompt template para generación de respuestas contextuales usando RAG (usar summaries en primera persona como contexto, opcionalmente filtrar por pilar específico)

## Streaming

- [ ] **streaming-1**: Implementar streaming de respuestas tipo ChatGPT usando Server-Sent Events (SSE) o WebSockets
- [ ] **streaming-2**: Crear endpoint /api/chat/stream para respuestas en streaming

## Authentication

- [ ] **auth-1**: Instalar y configurar Laravel Sanctum para autenticación API
- [ ] **auth-2**: Crear AuthController con métodos register(), login(), logout()
- [ ] **auth-3**: Crear RegisterRequest FormRequest con validación (name, email, password, password_confirmation)
- [ ] **auth-4**: Crear LoginRequest FormRequest con validación (email, password)
- [ ] **auth-5**: Configurar rutas de autenticación (POST /api/register, POST /api/login, POST /api/logout)
- [ ] **auth-6**: Crear middleware de autenticación para rutas protegidas

## Frontend

### Authentication Pages

- [ ] **frontend-auth-1**: Crear página Login.vue (formulario email/password, botón login, link a registro)
- [ ] **frontend-auth-2**: Crear página Register.vue (formulario name/email/password/confirm, botón register, link a login)
- [ ] **frontend-auth-3**: Crear layout AuthLayout.vue para páginas de autenticación (centrado, simple)

### Chat Interface

- [ ] **frontend-chat-1**: Crear layout AppLayout.vue con header (logo, nombre usuario, botón logout)
- [ ] **frontend-chat-2**: Crear página Chat.vue (componente principal del chat)
- [ ] **frontend-chat-3**: Crear componente ChatMessages.vue (lista de mensajes, scroll automático)
- [ ] **frontend-chat-4**: Crear componente ChatInput.vue (input de texto, botón enviar, disabled mientras carga)
- [ ] **frontend-chat-5**: Crear componente MessageBubble.vue (mensaje usuario/assistant con estilos diferentes)
- [ ] **frontend-chat-6**: Integrar API calls (POST /api/chat para enviar mensaje, GET /api/chat/history para historial)
- [ ] **frontend-chat-7**: Manejar estados de carga y errores en el chat
- [ ] **frontend-chat-8**: Implementar auto-scroll al recibir nuevos mensajes

### Navigation & Routing

- [ ] **frontend-nav-1**: Configurar rutas Inertia (/, /login, /register, /chat)
- [ ] **frontend-nav-2**: Crear middleware de redirección (usuarios autenticados → /chat, usuarios no autenticados → /login)
- [ ] **frontend-nav-3**: Compartir datos de usuario autenticado en Inertia (HandleInertiaRequests)

### Styling

- [ ] **frontend-style-1**: Aplicar estilos Tailwind básicos al chat (colores, espaciado, tipografía)
- [ ] **frontend-style-2**: Estilos responsivos para móvil y desktop
- [ ] **frontend-style-3**: Estados hover y focus en botones e inputs

## Testing

### Domain Layer Tests

- [ ] **testing-1**: Crear tests unitarios para ConversationValueEvaluator (evaluación de valor, filtro rápido, evaluación con LLM mockeado)
- [ ] **testing-2**: Crear tests unitarios para SummaryGenerator (generación de summary en primera persona, preservación de lenguaje)
- [ ] **testing-3**: Crear tests unitarios para PillarAssigner (análisis de pilares, creación dinámica, asignación múltiple)
- [ ] **testing-4**: Crear tests unitarios para Value Objects (Summary, Embedding, ValueEvaluationResult)

### Application Layer Tests

- [ ] **testing-5**: Crear tests para SendMessageUseCase (flujo completo, verificar que mensajes se guardan sin frame, actualización de session)
- [ ] **testing-6**: Crear tests para EvaluateConversationUseCase (orquestación completa: evaluación, summary, embedding, creación frame, asignación pilares)
- [ ] **testing-7**: Crear tests para SearchFramesUseCase (búsqueda semántica, filtrado por pilar)
- [ ] **testing-8**: Crear tests para InitializeUserPillarsUseCase (creación de pilares base)

### Infrastructure Layer Tests

- [ ] **testing-9**: Crear tests para EloquentRepositories (CRUD operations, búsquedas vectoriales)
- [ ] **testing-10**: Crear tests para OpenAIEmbeddingGenerator (integración con LLPhant, generación de embeddings)
- [ ] **testing-11**: Crear tests para PgVectorSearchService (búsqueda semántica con pgvector, índices HNSW)

### Integration Tests

- [ ] **testing-12**: Crear tests feature para ChatController (flujo completo de conversación end-to-end)
- [ ] **testing-13**: Crear tests feature para PillarController (obtener árbol, frames por pilar)
- [ ] **testing-14**: Crear tests para jobs programados (EvaluateConversationFramesJob con diferentes escenarios, InitializeUserPillarsJob, GenerateProactiveSuggestionsJob)

## Optimización

- [ ] **optimization-1**: Implementar caché para embeddings frecuentes y respuestas comunes
- [ ] **optimization-2**: Optimizar consultas vectoriales (ajustar parámetros HNSW, limitar resultados)
- [ ] **optimization-3**: Implementar rate limiting para evitar exceso de llamadas a APIs externas
- [ ] **optimization-4**: Implementar retry logic y fallbacks para errores de API

## Scheduling

- [x] **scheduling-1**: Configurar scheduled tasks en routes/console.php para jobs periódicos (EvaluateConversationFramesJob cada 5 minutos, GenerateProactiveSuggestionsJob)

## Documentación

- [ ] **documentation-1**: Documentar arquitectura general (Domain, Application, Infrastructure layers, principios SOLID aplicados)
- [ ] **documentation-2**: Documentar Value Objects (Summary, Embedding, ValueEvaluationResult) y su uso
- [ ] **documentation-3**: Documentar Repository Interfaces y sus implementaciones
- [ ] **documentation-4**: Documentar Use Cases y flujo de orquestación
- [ ] **documentation-5**: Documentar schemas de Structured Output para LLM (evaluación de valor, análisis de pilares, generación de summary)
- [ ] **documentation-6**: Documentar flujo de creación de frames (mensajes sin frame → evaluación después de 10 min → summary en primera persona → embedding del summary → asignación a pilares)
- [ ] **documentation-7**: Documentar formato de summary en primera persona y cómo preserva el lenguaje del usuario
- [ ] **documentation-8**: Documentar arquitectura de pilares jerárquicos (estructura, creación dinámica, multi-categorización, pilares base, jerarquías)
- [ ] **documentation-9**: Documentar Dependency Injection y Service Provider bindings

---

**Total**: 49 tareas completadas, 44 tareas pendientes (authentication, frontend, streaming, testing, optimization, documentation), 1 cancelada
