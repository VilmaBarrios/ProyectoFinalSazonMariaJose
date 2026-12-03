--
-- PostgreSQL database dump
--

\restrict dFZkNOPIlb1CuzQlqfZuRbrLzvn50lgQpXLPMtwubXnnLXJ2JxoGhwlOqFIPxJW

-- Dumped from database version 17.11 (Debian 17.11-1.pgdg13+2)
-- Dumped by pg_dump version 17.11 (Debian 17.11-1.pgdg13+2)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: accounts; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.accounts (
    id bigint NOT NULL,
    code character varying(20) NOT NULL,
    name character varying(255) NOT NULL,
    type character varying(255) NOT NULL,
    nature character varying(255) NOT NULL,
    cost_element character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT accounts_cost_element_check CHECK (((cost_element)::text = ANY ((ARRAY['MPD'::character varying, 'MOD'::character varying, 'CIF'::character varying])::text[]))),
    CONSTRAINT accounts_nature_check CHECK (((nature)::text = ANY ((ARRAY['deudora'::character varying, 'acreedora'::character varying])::text[]))),
    CONSTRAINT accounts_type_check CHECK (((type)::text = ANY ((ARRAY['activo'::character varying, 'pasivo'::character varying, 'patrimonio'::character varying, 'ingreso'::character varying, 'costo'::character varying, 'gasto'::character varying])::text[])))
);


ALTER TABLE public.accounts OWNER TO postgres;

--
-- Name: accounts_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.accounts_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.accounts_id_seq OWNER TO postgres;

--
-- Name: accounts_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.accounts_id_seq OWNED BY public.accounts.id;


--
-- Name: cache; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration bigint NOT NULL
);


ALTER TABLE public.cache OWNER TO postgres;

--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration bigint NOT NULL
);


ALTER TABLE public.cache_locks OWNER TO postgres;

--
-- Name: entry_details; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.entry_details (
    id bigint NOT NULL,
    journal_entry_id bigint NOT NULL,
    account_id bigint NOT NULL,
    debit numeric(12,2) DEFAULT '0'::numeric NOT NULL,
    credit numeric(12,2) DEFAULT '0'::numeric NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.entry_details OWNER TO postgres;

--
-- Name: entry_details_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.entry_details_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.entry_details_id_seq OWNER TO postgres;

--
-- Name: entry_details_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.entry_details_id_seq OWNED BY public.entry_details.id;


--
-- Name: evidences; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.evidences (
    id bigint NOT NULL,
    evidenceable_type character varying(255) NOT NULL,
    evidenceable_id bigint NOT NULL,
    field character varying(255),
    title character varying(255) NOT NULL,
    type character varying(255) NOT NULL,
    file_path character varying(255),
    source character varying(255),
    date date,
    annex character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT evidences_type_check CHECK (((type)::text = ANY ((ARRAY['factura'::character varying, 'cotizacion'::character varying, 'recibo'::character varying, 'ticket'::character varying, 'entrevista'::character varying, 'foto'::character varying, 'estado_financiero'::character varying, 'otro'::character varying])::text[])))
);


ALTER TABLE public.evidences OWNER TO postgres;

--
-- Name: evidences_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.evidences_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.evidences_id_seq OWNER TO postgres;

--
-- Name: evidences_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.evidences_id_seq OWNED BY public.evidences.id;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection character varying(255) NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.failed_jobs OWNER TO postgres;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.failed_jobs_id_seq OWNER TO postgres;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: investment_alternatives; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.investment_alternatives (
    id bigint NOT NULL,
    code character varying(5) NOT NULL,
    name character varying(255) NOT NULL,
    description text,
    initial_cost numeric(12,2) NOT NULL,
    useful_life smallint NOT NULL,
    salvage_value numeric(12,2) DEFAULT '0'::numeric NOT NULL,
    annual_operating_cost numeric(12,2) NOT NULL,
    annual_income numeric(12,2) NOT NULL,
    tmar numeric(6,4) NOT NULL,
    tax_rate numeric(6,4) DEFAULT 0.25 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.investment_alternatives OWNER TO postgres;

--
-- Name: investment_alternatives_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.investment_alternatives_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.investment_alternatives_id_seq OWNER TO postgres;

--
-- Name: investment_alternatives_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.investment_alternatives_id_seq OWNED BY public.investment_alternatives.id;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


ALTER TABLE public.job_batches OWNER TO postgres;

--
-- Name: jobs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


ALTER TABLE public.jobs OWNER TO postgres;

--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.jobs_id_seq OWNER TO postgres;

--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: journal_entries; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.journal_entries (
    id bigint NOT NULL,
    number integer NOT NULL,
    date date NOT NULL,
    description character varying(255) NOT NULL,
    user_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.journal_entries OWNER TO postgres;

--
-- Name: journal_entries_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.journal_entries_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.journal_entries_id_seq OWNER TO postgres;

--
-- Name: journal_entries_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.journal_entries_id_seq OWNED BY public.journal_entries.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


ALTER TABLE public.migrations OWNER TO postgres;

--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.migrations_id_seq OWNER TO postgres;

--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


ALTER TABLE public.password_reset_tokens OWNER TO postgres;

--
-- Name: sessions; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


ALTER TABLE public.sessions OWNER TO postgres;

--
-- Name: users; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    role character varying(255) DEFAULT 'usuario'::character varying NOT NULL,
    CONSTRAINT users_role_check CHECK (((role)::text = ANY ((ARRAY['admin'::character varying, 'usuario'::character varying])::text[])))
);


ALTER TABLE public.users OWNER TO postgres;

--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.users_id_seq OWNER TO postgres;

--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: accounts id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.accounts ALTER COLUMN id SET DEFAULT nextval('public.accounts_id_seq'::regclass);


--
-- Name: entry_details id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.entry_details ALTER COLUMN id SET DEFAULT nextval('public.entry_details_id_seq'::regclass);


--
-- Name: evidences id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.evidences ALTER COLUMN id SET DEFAULT nextval('public.evidences_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: investment_alternatives id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.investment_alternatives ALTER COLUMN id SET DEFAULT nextval('public.investment_alternatives_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: journal_entries id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.journal_entries ALTER COLUMN id SET DEFAULT nextval('public.journal_entries_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Data for Name: accounts; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.accounts (id, code, name, type, nature, cost_element, created_at, updated_at) FROM stdin;
1	1101	Efectivo y equivalentes	activo	deudora	\N	2026-12-01 02:48:49	2026-12-01 02:48:49
2	1102	Inventario de materia prima	activo	deudora	\N	2026-12-01 02:48:49	2026-12-01 02:48:49
3	1201	Cocina industrial 3 quemadores	activo	deudora	\N	2026-12-01 02:48:49	2026-12-01 02:48:49
4	1202	Refrigerador comercial	activo	deudora	\N	2026-12-01 02:48:49	2026-12-01 02:48:49
5	1203	Mobiliario	activo	deudora	\N	2026-12-01 02:48:49	2026-12-01 02:48:49
6	1204	Vajilla y utensilios	activo	deudora	\N	2026-12-01 02:48:49	2026-12-01 02:48:49
7	1205	Cilindros de gas	activo	deudora	\N	2026-12-01 02:48:49	2026-12-01 02:48:49
8	3101	Capital	patrimonio	acreedora	\N	2026-12-01 02:48:49	2026-12-01 02:48:49
9	4101	Ventas de menús	ingreso	acreedora	\N	2026-12-01 02:48:49	2026-12-01 02:48:49
10	5101	Materia prima directa	costo	deudora	MPD	2026-12-01 02:48:49	2026-12-01 02:48:49
11	5102	Mano de obra directa	costo	deudora	MOD	2026-12-01 02:48:49	2026-12-01 02:48:49
12	5103	Gas propano	costo	deudora	CIF	2026-12-01 02:48:49	2026-12-01 02:48:49
13	5104	Energía eléctrica	costo	deudora	CIF	2026-12-01 02:48:49	2026-12-01 02:48:49
14	5105	Agua potable	costo	deudora	CIF	2026-12-01 02:48:49	2026-12-01 02:48:49
15	6101	Gastos de operación	gasto	deudora	\N	2026-12-01 02:48:49	2026-12-01 02:48:49
\.


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cache (key, value, expiration) FROM stdin;
\.


--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cache_locks (key, owner, expiration) FROM stdin;
\.


--
-- Data for Name: entry_details; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.entry_details (id, journal_entry_id, account_id, debit, credit, created_at, updated_at) FROM stdin;
43	1	1	100.00	0.00	2026-12-01 03:42:17	2026-12-01 03:42:17
44	1	3	350.00	0.00	2026-12-01 03:42:17	2026-12-01 03:42:17
45	1	4	600.00	0.00	2026-12-01 03:42:17	2026-12-01 03:42:17
46	1	5	450.00	0.00	2026-12-01 03:42:17	2026-12-01 03:42:17
47	1	6	180.00	0.00	2026-12-01 03:42:17	2026-12-01 03:42:17
48	1	7	100.00	0.00	2026-12-01 03:42:17	2026-12-01 03:42:17
49	1	2	250.00	0.00	2026-12-01 03:42:17	2026-12-01 03:42:17
50	1	8	0.00	2030.00	2026-12-01 03:42:17	2026-12-01 03:42:17
51	2	1	6480.00	0.00	2026-12-01 03:42:17	2026-12-01 03:42:17
52	2	9	0.00	6480.00	2026-12-01 03:42:17	2026-12-01 03:42:17
53	3	10	2916.00	0.00	2026-12-01 03:42:17	2026-12-01 03:42:17
54	3	1	0.00	2916.00	2026-12-01 03:42:17	2026-12-01 03:42:17
55	4	11	450.00	0.00	2026-12-01 03:42:17	2026-12-01 03:42:17
56	4	1	0.00	450.00	2026-12-01 03:42:17	2026-12-01 03:42:17
57	5	12	120.00	0.00	2026-12-01 03:42:17	2026-12-01 03:42:17
58	5	1	0.00	120.00	2026-12-01 03:42:17	2026-12-01 03:42:17
59	6	13	90.00	0.00	2026-12-01 03:42:17	2026-12-01 03:42:17
60	6	14	7.00	0.00	2026-12-01 03:42:17	2026-12-01 03:42:17
61	6	1	0.00	97.00	2026-12-01 03:42:17	2026-12-01 03:42:17
62	7	15	120.00	0.00	2026-12-01 03:42:17	2026-12-01 03:42:17
63	7	1	0.00	120.00	2026-12-01 03:42:17	2026-12-01 03:42:17
66	8	12	50.00	0.00	2026-12-01 23:40:06	2026-12-01 23:40:06
67	8	1	0.00	50.00	2026-12-01 23:40:06	2026-12-01 23:40:06
68	9	1	12.00	0.00	2026-12-03 15:32:55	2026-12-03 15:32:55
69	9	7	0.00	12.00	2026-12-03 15:32:55	2026-12-03 15:32:55
\.


--
-- Data for Name: evidences; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.evidences (id, evidenceable_type, evidenceable_id, field, title, type, file_path, source, date, annex, created_at, updated_at) FROM stdin;
1	App\\Models\\InvestmentAlternative	1	initial_cost	Cotización equipo nuevo	cotizacion	\N	Cotización de proveedor	\N	3	2026-12-01 02:48:49	2026-12-01 02:48:49
2	App\\Models\\InvestmentAlternative	2	initial_cost	Cotización equipo usado	cotizacion	\N	Cotización de vendedor	\N	4	2026-12-01 02:48:49	2026-12-01 02:48:49
3	App\\Models\\InvestmentAlternative	1	useful_life	Entrevista a la propietaria	entrevista	\N	Entrevista formal con la propietaria del comedor	\N	2	2026-12-01 02:48:49	2026-12-01 02:48:49
4	App\\Models\\InvestmentAlternative	1	salvage_value	Entrevista a la propietaria	entrevista	\N	Entrevista formal con la propietaria del comedor	\N	2	2026-12-01 02:48:49	2026-12-01 02:48:49
5	App\\Models\\InvestmentAlternative	1	annual_operating_cost	Entrevista a la propietaria	entrevista	\N	Entrevista formal con la propietaria del comedor	\N	2	2026-12-01 02:48:49	2026-12-01 02:48:49
6	App\\Models\\InvestmentAlternative	1	annual_income	Entrevista a la propietaria	entrevista	\N	Entrevista formal con la propietaria del comedor	\N	2	2026-12-01 02:48:49	2026-12-01 02:48:49
7	App\\Models\\InvestmentAlternative	2	useful_life	Entrevista a la propietaria	entrevista	\N	Entrevista formal con la propietaria del comedor	\N	2	2026-12-01 02:48:49	2026-12-01 02:48:49
8	App\\Models\\InvestmentAlternative	2	salvage_value	Entrevista a la propietaria	entrevista	\N	Entrevista formal con la propietaria del comedor	\N	2	2026-12-01 02:48:49	2026-12-01 02:48:49
9	App\\Models\\InvestmentAlternative	2	annual_operating_cost	Entrevista a la propietaria	entrevista	\N	Entrevista formal con la propietaria del comedor	\N	2	2026-12-01 02:48:49	2026-12-01 02:48:49
10	App\\Models\\InvestmentAlternative	2	annual_income	Entrevista a la propietaria	entrevista	\N	Entrevista formal con la propietaria del comedor	\N	2	2026-12-01 02:48:49	2026-12-01 02:48:49
11	App\\Models\\JournalEntry	8	\N	Respaldo de la partida N° 8	foto	evidences/JorPkWEnkqc4g4Hknn3UMgChIWEyzebkphwR3brp.jpg	CHOSO.jpg	2026-12-01	\N	2026-12-01 23:40:06	2026-12-01 23:40:06
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: investment_alternatives; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.investment_alternatives (id, code, name, description, initial_cost, useful_life, salvage_value, annual_operating_cost, annual_income, tmar, tax_rate, created_at, updated_at) FROM stdin;
1	A	Equipo nuevo	Compra de equipo de cocina nuevo	950.00	10	200.00	150.00	2927.00	0.1200	0.2500	2026-12-01 02:48:49	2026-12-01 03:42:18
2	B	Equipo usado	Compra de equipo de cocina usado	480.00	4	50.00	320.00	2927.00	0.1200	0.2500	2026-12-01 02:48:49	2026-12-01 03:42:18
\.


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.job_batches (id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at) FROM stdin;
\.


--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.jobs (id, queue, payload, attempts, reserved_at, available_at, created_at) FROM stdin;
\.


--
-- Data for Name: journal_entries; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.journal_entries (id, number, date, description, user_id, created_at, updated_at) FROM stdin;
1	1	2026-09-01	Balance de apertura del comedor	\N	2026-12-01 02:48:49	2026-12-01 02:48:49
2	2	2026-09-30	Ventas del mes: 810 menús	\N	2026-12-01 02:48:49	2026-12-01 02:48:49
3	3	2026-09-30	Compras de materia prima del mes	\N	2026-12-01 02:48:49	2026-12-01 02:48:49
4	4	2026-09-30	Pago de mano de obra (1 empleada, $15/día)	\N	2026-12-01 02:48:49	2026-12-01 02:48:49
5	5	2026-09-30	Pago de gas propano	\N	2026-12-01 02:48:49	2026-12-01 02:48:49
6	6	2026-09-30	Pago de energía eléctrica y agua	\N	2026-12-01 02:48:49	2026-12-01 02:48:49
7	7	2026-09-30	Gastos de operación del mes	\N	2026-12-01 02:48:49	2026-12-01 02:48:49
8	8	2026-12-01	Compra de gas propano	1	2026-12-01 23:38:35	2026-12-01 23:38:35
9	9	2026-12-03	Compra de gas propano	1	2026-12-03 15:32:55	2026-12-03 15:32:55
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_users_table	1
2	0001_01_01_000001_create_cache_table	1
3	0001_01_01_000002_create_jobs_table	1
4	2026_12_01_023721_create_accounts_table	2
5	2026_12_01_023731_create_journal_entries_table	2
6	2026_12_01_023737_create_investment_alternatives_table	2
7	2026_12_01_023744_create_evidences_table	2
8	2026_12_01_033352_add_role_to_users_table	3
\.


--
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.password_reset_tokens (email, token, created_at) FROM stdin;
\.


--
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.sessions (id, user_id, ip_address, user_agent, payload, last_activity) FROM stdin;
\.


--
-- Name: accounts_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.accounts_id_seq', 15, true);


--
-- Name: entry_details_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.entry_details_id_seq', 69, true);


--
-- Name: evidences_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.evidences_id_seq', 11, true);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: investment_alternatives_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.investment_alternatives_id_seq', 2, true);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: journal_entries_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.journal_entries_id_seq', 9, true);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.migrations_id_seq', 8, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.users_id_seq', 2, true);


--
-- Name: accounts accounts_code_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.accounts
    ADD CONSTRAINT accounts_code_unique UNIQUE (code);


--
-- Name: accounts accounts_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.accounts
    ADD CONSTRAINT accounts_pkey PRIMARY KEY (id);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: entry_details entry_details_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.entry_details
    ADD CONSTRAINT entry_details_pkey PRIMARY KEY (id);


--
-- Name: evidences evidences_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.evidences
    ADD CONSTRAINT evidences_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: investment_alternatives investment_alternatives_code_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.investment_alternatives
    ADD CONSTRAINT investment_alternatives_code_unique UNIQUE (code);


--
-- Name: investment_alternatives investment_alternatives_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.investment_alternatives
    ADD CONSTRAINT investment_alternatives_pkey PRIMARY KEY (id);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: journal_entries journal_entries_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.journal_entries
    ADD CONSTRAINT journal_entries_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: cache_expiration_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX cache_expiration_index ON public.cache USING btree (expiration);


--
-- Name: cache_locks_expiration_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX cache_locks_expiration_index ON public.cache_locks USING btree (expiration);


--
-- Name: evidences_evidenceable_type_evidenceable_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX evidences_evidenceable_type_evidenceable_id_index ON public.evidences USING btree (evidenceable_type, evidenceable_id);


--
-- Name: failed_jobs_connection_queue_failed_at_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX failed_jobs_connection_queue_failed_at_index ON public.failed_jobs USING btree (connection, queue, failed_at);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: entry_details entry_details_account_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.entry_details
    ADD CONSTRAINT entry_details_account_id_foreign FOREIGN KEY (account_id) REFERENCES public.accounts(id) ON DELETE RESTRICT;


--
-- Name: entry_details entry_details_journal_entry_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.entry_details
    ADD CONSTRAINT entry_details_journal_entry_id_foreign FOREIGN KEY (journal_entry_id) REFERENCES public.journal_entries(id) ON DELETE CASCADE;


--
-- Name: journal_entries journal_entries_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.journal_entries
    ADD CONSTRAINT journal_entries_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- PostgreSQL database dump complete
--

\unrestrict dFZkNOPIlb1CuzQlqfZuRbrLzvn50lgQpXLPMtwubXnnLXJ2JxoGhwlOqFIPxJW

