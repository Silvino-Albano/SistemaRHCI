-- ============================================================
-- MODULU: PROSESU DISIPLINÁR — Conselho de Imprensa TL
-- Favor kopia hotu-hotu, kola iha pgAdmin Query Tool, halo RUN.
-- Depende husi tabela sira ne'ebé ona iha: employees, permissions,
-- role_permissions, roles, fn_audit_trigger()
-- ============================================================

-- ---------- 1) ENUM TYPES ----------
CREATE TYPE public.disciplinary_status AS ENUM (
    'aberta',             -- caso rejistadu, seidauk investiga
    'em_investigacao',    -- instrutor hala'o investigasaun
    'defesa_apresentada', -- funsionáriu apresenta defeza eskrita
    'parecer_drh',        -- DRH analiza no fó parecer
    'decidida',           -- desizaun final tomadu ona
    'recurso',            -- funsionáriu submete rekursu kontra desizaun
    'arquivada'           -- caso taka sein sansaun
);

CREATE TYPE public.disciplinary_sanction_type AS ENUM (
    'sem_sancao',
    'advertencia_verbal',
    'advertencia_escrita',
    'multa',
    'suspensao',
    'demissao'
);

CREATE TYPE public.disciplinary_action_type AS ENUM (
    'notificacao',
    'investigacao',
    'defesa',
    'parecer',
    'decisao',
    'recurso',
    'arquivamento'
);

-- ---------- 2) TIPU INFRASAUN (lookup, konfigurável) ----------
CREATE TABLE public.disciplinary_infraction_types (
    id smallint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    code character varying(30) NOT NULL UNIQUE,
    name character varying(150) NOT NULL,
    severity character varying(20) NOT NULL DEFAULT 'leve', -- leve / grave / muito_grave
    legal_reference text,
    is_active boolean NOT NULL DEFAULT true
);

-- Sujestaun tipu inisiál — favor ajusta/troka tuir Estatutu Funsaun Públika real
INSERT INTO public.disciplinary_infraction_types (code, name, severity, legal_reference) VALUES
    ('atraso_repetido',    'Atraso repetidu sein razaun válidu',              'leve',        NULL),
    ('abandono_posto',     'Abandona fatin servisu sein autorizasaun',        'grave',       NULL),
    ('insubordinacao',     'Insubordinasaun ba superior hierárkiku',          'grave',       NULL),
    ('conduta_impropria',  'Kondutu impropriu / dezrespeitu iha servisu',      'grave',       NULL),
    ('violacao_etica',     'Violasaun kódigu étiku/konfidensialidade',        'muito_grave', NULL),
    ('corrupcao_fraude',   'Korrupsaun, fraude ka dezvia rekursu',            'muito_grave', NULL);

-- ---------- 3) KAZU PRINSIPÁL ----------
CREATE TABLE public.disciplinary_cases (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    case_number character varying(30) NOT NULL UNIQUE,          -- ez: "PD-2026-0007"
    employee_id bigint NOT NULL REFERENCES public.employees(id),      -- funsionáriu akuzadu
    reported_by bigint REFERENCES public.employees(id),               -- see mak rejista/denunsia
    infraction_type_id smallint REFERENCES public.disciplinary_infraction_types(id),
    description text NOT NULL,
    opened_date date NOT NULL DEFAULT CURRENT_DATE,
    status public.disciplinary_status NOT NULL DEFAULT 'aberta',
    instructor_id bigint REFERENCES public.employees(id),             -- lidera investigasaun
    final_sanction public.disciplinary_sanction_type,
    sanction_detail text,          -- ez: "suspensaun 5 loron sein vensimentu"
    decided_by bigint REFERENCES public.employees(id),
    decided_at timestamptz,
    has_appeal boolean NOT NULL DEFAULT false,
    appeal_result text,
    created_at timestamptz NOT NULL DEFAULT now(),
    updated_at timestamptz NOT NULL DEFAULT now()
);

CREATE INDEX idx_disc_cases_employee ON public.disciplinary_cases(employee_id);
CREATE INDEX idx_disc_cases_status ON public.disciplinary_cases(status);
CREATE INDEX idx_disc_cases_instructor ON public.disciplinary_cases(instructor_id);

-- ---------- 4) ISTÓRIA/AKSAUN KADA PASU ----------
CREATE TABLE public.disciplinary_case_actions (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    case_id bigint NOT NULL REFERENCES public.disciplinary_cases(id) ON DELETE CASCADE,
    action_type public.disciplinary_action_type NOT NULL,
    actor_id bigint REFERENCES public.employees(id),
    action_date timestamptz NOT NULL DEFAULT now(),
    comment text
);

CREATE INDEX idx_disc_actions_case ON public.disciplinary_case_actions(case_id);

-- ---------- 5) DOKUMENTU (rai binário hanesan tabela "documentos") ----------
CREATE TABLE public.disciplinary_documents (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    case_id bigint NOT NULL REFERENCES public.disciplinary_cases(id) ON DELETE CASCADE,
    document_type character varying(50) NOT NULL, -- notificacao/defesa/relatorio/decisao/outro
    file_name text NOT NULL,
    mime_type character varying(100),
    file_data bytea NOT NULL,
    uploaded_by bigint REFERENCES public.employees(id),
    uploaded_at timestamptz NOT NULL DEFAULT now()
);

CREATE INDEX idx_disc_documents_case ON public.disciplinary_documents(case_id);

-- ---------- 6) TRIGGER AUDITORIA (hanesan padraun ita nian) ----------
CREATE TRIGGER trg_audit_disciplinary_cases
    AFTER INSERT OR DELETE OR UPDATE ON public.disciplinary_cases
    FOR EACH ROW EXECUTE FUNCTION public.fn_audit_trigger();

CREATE TRIGGER trg_audit_disciplinary_case_actions
    AFTER INSERT OR DELETE OR UPDATE ON public.disciplinary_case_actions
    FOR EACH ROW EXECUTE FUNCTION public.fn_audit_trigger();

-- ---------- 7) PERMISSAUN FOUN (aparese iha Admin > Role & Permissaun) ----------
INSERT INTO public.permissions (code, module, description) VALUES
    ('disciplinary.view',    'disciplinary', 'Haree lista/detallu prosesu disiplinár (tuir eskopu hierarkia)'),
    ('disciplinary.create',  'disciplinary', 'Rejista/loke prosesu disiplinár foun'),
    ('disciplinary.manage',  'disciplinary', 'Aumenta aksaun investigasaun/defeza/parecer iha kazu'),
    ('disciplinary.decide',  'disciplinary', 'Halo desizaun final (sansaun) ba kazu disiplinár')
ON CONFLICT (code) DO NOTHING;

-- Asosia permissaun ba role jestaun/topo — ajusta tuir estrutura role ita-nian
INSERT INTO public.role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM public.roles r
CROSS JOIN public.permissions p
WHERE p.code IN ('disciplinary.view','disciplinary.create','disciplinary.manage','disciplinary.decide')
  AND r.code IN ('diretor_rh','diretor_executivo','presidente','admin')
ON CONFLICT DO NOTHING;

INSERT INTO public.role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM public.roles r
CROSS JOIN public.permissions p
WHERE p.code IN ('disciplinary.view','disciplinary.create')
  AND r.code IN ('xefe_departamento','diretor','conselheiro','fiskal_unico','funcionario_experiente')
ON CONFLICT DO NOTHING;

-- FIM
