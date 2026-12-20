--
-- PostgreSQL database dump
--

\restrict SakXkNRVzQebcCbKVnWajQVST60Yly3yl2ScEpL1zIPZWBOwkc1eQ59V2QQxdCC

-- Dumped from database version 18.6
-- Dumped by pg_dump version 18.6

-- Started on 2026-12-07 23:28:49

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

--
-- TOC entry 6 (class 2615 OID 16854)
-- Name: lab_simple; Type: SCHEMA; Schema: -; Owner: postgres
--

CREATE SCHEMA lab_simple;


ALTER SCHEMA lab_simple OWNER TO postgres;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 225 (class 1259 OID 16950)
-- Name: customer; Type: TABLE; Schema: lab_simple; Owner: postgres
--

CREATE TABLE lab_simple.customer (
    id_customer integer NOT NULL,
    nama character varying(100) NOT NULL,
    no_wa character varying(15),
    alamat character varying(255)
);


ALTER TABLE lab_simple.customer OWNER TO postgres;

--
-- TOC entry 224 (class 1259 OID 16949)
-- Name: customer_id_customer_seq; Type: SEQUENCE; Schema: lab_simple; Owner: postgres
--

CREATE SEQUENCE lab_simple.customer_id_customer_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE lab_simple.customer_id_customer_seq OWNER TO postgres;

--
-- TOC entry 5105 (class 0 OID 0)
-- Dependencies: 224
-- Name: customer_id_customer_seq; Type: SEQUENCE OWNED BY; Schema: lab_simple; Owner: postgres
--

ALTER SEQUENCE lab_simple.customer_id_customer_seq OWNED BY lab_simple.customer.id_customer;


--
-- TOC entry 234 (class 1259 OID 17046)
-- Name: delivery; Type: TABLE; Schema: lab_simple; Owner: postgres
--

CREATE TABLE lab_simple.delivery (
    id_delivery integer NOT NULL,
    id_order integer NOT NULL,
    tipe character varying(20) NOT NULL,
    nama_kurir character varying(100),
    alamat_tujuan character varying(255) NOT NULL,
    biaya_kirim numeric(12,2) DEFAULT 0 NOT NULL,
    status_pengiriman character varying(15) DEFAULT 'Menunggu'::character varying NOT NULL,
    CONSTRAINT delivery_biaya_kirim_check CHECK ((biaya_kirim >= (0)::numeric)),
    CONSTRAINT delivery_status_pengiriman_check CHECK (((status_pengiriman)::text = ANY ((ARRAY['Menunggu'::character varying, 'Dikirim'::character varying, 'Terkirim'::character varying, 'Dibatalkan'::character varying])::text[])))
);


ALTER TABLE lab_simple.delivery OWNER TO postgres;

--
-- TOC entry 233 (class 1259 OID 17045)
-- Name: delivery_id_delivery_seq; Type: SEQUENCE; Schema: lab_simple; Owner: postgres
--

CREATE SEQUENCE lab_simple.delivery_id_delivery_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE lab_simple.delivery_id_delivery_seq OWNER TO postgres;

--
-- TOC entry 5106 (class 0 OID 0)
-- Dependencies: 233
-- Name: delivery_id_delivery_seq; Type: SEQUENCE OWNED BY; Schema: lab_simple; Owner: postgres
--

ALTER SEQUENCE lab_simple.delivery_id_delivery_seq OWNED BY lab_simple.delivery.id_delivery;


--
-- TOC entry 223 (class 1259 OID 16933)
-- Name: employee; Type: TABLE; Schema: lab_simple; Owner: postgres
--

CREATE TABLE lab_simple.employee (
    id_employee integer NOT NULL,
    id_owner integer NOT NULL,
    nama character varying(100) NOT NULL,
    peran character varying(30) NOT NULL,
    no_hp character varying(15) NOT NULL
);


ALTER TABLE lab_simple.employee OWNER TO postgres;

--
-- TOC entry 222 (class 1259 OID 16932)
-- Name: employee_id_employee_seq; Type: SEQUENCE; Schema: lab_simple; Owner: postgres
--

CREATE SEQUENCE lab_simple.employee_id_employee_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE lab_simple.employee_id_employee_seq OWNER TO postgres;

--
-- TOC entry 5107 (class 0 OID 0)
-- Dependencies: 222
-- Name: employee_id_employee_seq; Type: SEQUENCE OWNED BY; Schema: lab_simple; Owner: postgres
--

ALTER SEQUENCE lab_simple.employee_id_employee_seq OWNED BY lab_simple.employee.id_employee;


--
-- TOC entry 237 (class 1259 OID 17105)
-- Name: gojek_order; Type: TABLE; Schema: lab_simple; Owner: postgres
--

CREATE TABLE lab_simple.gojek_order (
    id_order integer NOT NULL,
    id_gofood character varying(30) NOT NULL,
    komisi_platform numeric(12,2) DEFAULT 0 NOT NULL,
    CONSTRAINT gojek_order_komisi_platform_check CHECK ((komisi_platform >= (0)::numeric))
);


ALTER TABLE lab_simple.gojek_order OWNER TO postgres;

--
-- TOC entry 235 (class 1259 OID 17069)
-- Name: order_item; Type: TABLE; Schema: lab_simple; Owner: postgres
--

CREATE TABLE lab_simple.order_item (
    id_order integer NOT NULL,
    no_baris integer NOT NULL,
    id_product integer NOT NULL,
    kondisi character varying(10) NOT NULL,
    kuantitas integer NOT NULL,
    harga_saat_order numeric(12,2) NOT NULL,
    CONSTRAINT order_item_harga_saat_order_check CHECK ((harga_saat_order >= (0)::numeric)),
    CONSTRAINT order_item_kuantitas_check CHECK ((kuantitas >= 1)),
    CONSTRAINT order_item_no_baris_check CHECK ((no_baris >= 1))
);


ALTER TABLE lab_simple.order_item OWNER TO postgres;

--
-- TOC entry 230 (class 1259 OID 16996)
-- Name: orders; Type: TABLE; Schema: lab_simple; Owner: postgres
--

CREATE TABLE lab_simple.orders (
    id_order integer NOT NULL,
    id_customer integer NOT NULL,
    id_employee integer NOT NULL,
    tanggal_order timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    status_order character varying(15) DEFAULT 'Pending'::character varying NOT NULL,
    catatan text,
    CONSTRAINT orders_status_order_check CHECK (((status_order)::text = ANY ((ARRAY['Pending'::character varying, 'Diproses'::character varying, 'Selesai'::character varying, 'Dibatalkan'::character varying])::text[])))
);


ALTER TABLE lab_simple.orders OWNER TO postgres;

--
-- TOC entry 229 (class 1259 OID 16995)
-- Name: orders_id_order_seq; Type: SEQUENCE; Schema: lab_simple; Owner: postgres
--

CREATE SEQUENCE lab_simple.orders_id_order_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE lab_simple.orders_id_order_seq OWNER TO postgres;

--
-- TOC entry 5108 (class 0 OID 0)
-- Dependencies: 229
-- Name: orders_id_order_seq; Type: SEQUENCE OWNED BY; Schema: lab_simple; Owner: postgres
--

ALTER SEQUENCE lab_simple.orders_id_order_seq OWNED BY lab_simple.orders.id_order;


--
-- TOC entry 221 (class 1259 OID 16921)
-- Name: owner; Type: TABLE; Schema: lab_simple; Owner: postgres
--

CREATE TABLE lab_simple.owner (
    id_owner integer NOT NULL,
    nama character varying(100) NOT NULL,
    no_hp character varying(15) NOT NULL,
    email character varying(100)
);


ALTER TABLE lab_simple.owner OWNER TO postgres;

--
-- TOC entry 220 (class 1259 OID 16920)
-- Name: owner_id_owner_seq; Type: SEQUENCE; Schema: lab_simple; Owner: postgres
--

CREATE SEQUENCE lab_simple.owner_id_owner_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE lab_simple.owner_id_owner_seq OWNER TO postgres;

--
-- TOC entry 5109 (class 0 OID 0)
-- Dependencies: 220
-- Name: owner_id_owner_seq; Type: SEQUENCE OWNED BY; Schema: lab_simple; Owner: postgres
--

ALTER SEQUENCE lab_simple.owner_id_owner_seq OWNED BY lab_simple.owner.id_owner;


--
-- TOC entry 232 (class 1259 OID 17023)
-- Name: payment; Type: TABLE; Schema: lab_simple; Owner: postgres
--

CREATE TABLE lab_simple.payment (
    id_payment integer NOT NULL,
    id_order integer NOT NULL,
    tanggal_bayar timestamp without time zone,
    jumlah numeric(12,2) NOT NULL,
    metode_pembayaran character varying(20) NOT NULL,
    status character varying(10) DEFAULT 'Pending'::character varying NOT NULL,
    CONSTRAINT payment_check CHECK ((((status)::text = 'Lunas'::text) = (tanggal_bayar IS NOT NULL))),
    CONSTRAINT payment_jumlah_check CHECK ((jumlah >= (0)::numeric)),
    CONSTRAINT payment_status_check CHECK (((status)::text = ANY ((ARRAY['Pending'::character varying, 'Lunas'::character varying])::text[])))
);


ALTER TABLE lab_simple.payment OWNER TO postgres;

--
-- TOC entry 231 (class 1259 OID 17022)
-- Name: payment_id_payment_seq; Type: SEQUENCE; Schema: lab_simple; Owner: postgres
--

CREATE SEQUENCE lab_simple.payment_id_payment_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE lab_simple.payment_id_payment_seq OWNER TO postgres;

--
-- TOC entry 5110 (class 0 OID 0)
-- Dependencies: 231
-- Name: payment_id_payment_seq; Type: SEQUENCE OWNED BY; Schema: lab_simple; Owner: postgres
--

ALTER SEQUENCE lab_simple.payment_id_payment_seq OWNED BY lab_simple.payment.id_payment;


--
-- TOC entry 227 (class 1259 OID 16961)
-- Name: product; Type: TABLE; Schema: lab_simple; Owner: postgres
--

CREATE TABLE lab_simple.product (
    id_product integer NOT NULL,
    nama_produk character varying(100) NOT NULL,
    deskripsi text,
    status_aktif boolean DEFAULT true NOT NULL
);


ALTER TABLE lab_simple.product OWNER TO postgres;

--
-- TOC entry 226 (class 1259 OID 16960)
-- Name: product_id_product_seq; Type: SEQUENCE; Schema: lab_simple; Owner: postgres
--

CREATE SEQUENCE lab_simple.product_id_product_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE lab_simple.product_id_product_seq OWNER TO postgres;

--
-- TOC entry 5111 (class 0 OID 0)
-- Dependencies: 226
-- Name: product_id_product_seq; Type: SEQUENCE OWNED BY; Schema: lab_simple; Owner: postgres
--

ALTER SEQUENCE lab_simple.product_id_product_seq OWNED BY lab_simple.product.id_product;


--
-- TOC entry 228 (class 1259 OID 16973)
-- Name: product_variant; Type: TABLE; Schema: lab_simple; Owner: postgres
--

CREATE TABLE lab_simple.product_variant (
    id_product integer NOT NULL,
    kondisi character varying(10) NOT NULL,
    ukuran_porsi character varying(20) NOT NULL,
    harga numeric(12,2) NOT NULL,
    stok integer DEFAULT 0 NOT NULL,
    kapasitas_harian integer DEFAULT 0 NOT NULL,
    CONSTRAINT product_variant_harga_check CHECK ((harga >= (0)::numeric)),
    CONSTRAINT product_variant_kapasitas_harian_check CHECK ((kapasitas_harian >= 0)),
    CONSTRAINT product_variant_kondisi_check CHECK (((kondisi)::text = ANY ((ARRAY['Matang'::character varying, 'Frozen'::character varying])::text[]))),
    CONSTRAINT product_variant_stok_check CHECK ((stok >= 0))
);


ALTER TABLE lab_simple.product_variant OWNER TO postgres;

--
-- TOC entry 236 (class 1259 OID 17093)
-- Name: wa_order; Type: TABLE; Schema: lab_simple; Owner: postgres
--

CREATE TABLE lab_simple.wa_order (
    id_order integer NOT NULL,
    ref_chat character varying(100),
    waktu_chat_masuk timestamp without time zone NOT NULL
);


ALTER TABLE lab_simple.wa_order OWNER TO postgres;

--
-- TOC entry 4858 (class 2604 OID 16953)
-- Name: customer id_customer; Type: DEFAULT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.customer ALTER COLUMN id_customer SET DEFAULT nextval('lab_simple.customer_id_customer_seq'::regclass);


--
-- TOC entry 4868 (class 2604 OID 17049)
-- Name: delivery id_delivery; Type: DEFAULT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.delivery ALTER COLUMN id_delivery SET DEFAULT nextval('lab_simple.delivery_id_delivery_seq'::regclass);


--
-- TOC entry 4857 (class 2604 OID 16936)
-- Name: employee id_employee; Type: DEFAULT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.employee ALTER COLUMN id_employee SET DEFAULT nextval('lab_simple.employee_id_employee_seq'::regclass);


--
-- TOC entry 4863 (class 2604 OID 16999)
-- Name: orders id_order; Type: DEFAULT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.orders ALTER COLUMN id_order SET DEFAULT nextval('lab_simple.orders_id_order_seq'::regclass);


--
-- TOC entry 4856 (class 2604 OID 16924)
-- Name: owner id_owner; Type: DEFAULT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.owner ALTER COLUMN id_owner SET DEFAULT nextval('lab_simple.owner_id_owner_seq'::regclass);


--
-- TOC entry 4866 (class 2604 OID 17026)
-- Name: payment id_payment; Type: DEFAULT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.payment ALTER COLUMN id_payment SET DEFAULT nextval('lab_simple.payment_id_payment_seq'::regclass);


--
-- TOC entry 4859 (class 2604 OID 16964)
-- Name: product id_product; Type: DEFAULT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.product ALTER COLUMN id_product SET DEFAULT nextval('lab_simple.product_id_product_seq'::regclass);


--
-- TOC entry 5087 (class 0 OID 16950)
-- Dependencies: 225
-- Data for Name: customer; Type: TABLE DATA; Schema: lab_simple; Owner: postgres
--

COPY lab_simple.customer (id_customer, nama, no_wa, alamat) FROM stdin;
1	Ahmad Fauzi	082111111101	Bogor
2	Nadia Putri	082111111102	Depok
3	Rafi Akbar	082111111103	Jakarta
4	Intan Permata	082111111104	Bekasi
5	Dimas Saputra	082111111105	Tangerang
\.


--
-- TOC entry 5096 (class 0 OID 17046)
-- Dependencies: 234
-- Data for Name: delivery; Type: TABLE DATA; Schema: lab_simple; Owner: postgres
--

COPY lab_simple.delivery (id_delivery, id_order, tipe, nama_kurir, alamat_tujuan, biaya_kirim, status_pengiriman) FROM stdin;
1	1	Delivery	JNE	Bogor	10000.00	Terkirim
2	2	Delivery	GoSend	Depok	12000.00	Dikirim
3	3	Delivery	GrabExpress	Jakarta	15000.00	Menunggu
4	4	Delivery	JNE	Bekasi	10000.00	Terkirim
5	6	Delivery	GoSend	Tangerang	12000.00	Terkirim
\.


--
-- TOC entry 5085 (class 0 OID 16933)
-- Dependencies: 223
-- Data for Name: employee; Type: TABLE DATA; Schema: lab_simple; Owner: postgres
--

COPY lab_simple.employee (id_employee, id_owner, nama, peran, no_hp) FROM stdin;
1	1	Agus	Kasir	081111111101
2	2	Rina	Admin	081111111102
3	3	Doni	Koki	081111111103
4	4	Maya	Kasir	081111111104
5	5	Fajar	Admin	081111111105
\.


--
-- TOC entry 5099 (class 0 OID 17105)
-- Dependencies: 237
-- Data for Name: gojek_order; Type: TABLE DATA; Schema: lab_simple; Owner: postgres
--

COPY lab_simple.gojek_order (id_order, id_gofood, komisi_platform) FROM stdin;
6	GF-001	5000.00
7	GF-002	3000.00
8	GF-003	4000.00
9	GF-004	3500.00
10	GF-005	4500.00
\.


--
-- TOC entry 5097 (class 0 OID 17069)
-- Dependencies: 235
-- Data for Name: order_item; Type: TABLE DATA; Schema: lab_simple; Owner: postgres
--

COPY lab_simple.order_item (id_order, no_baris, id_product, kondisi, kuantitas, harga_saat_order) FROM stdin;
1	1	1	Matang	2	20000.00
2	1	2	Matang	2	25000.00
3	1	3	Matang	2	28000.00
4	1	4	Matang	2	23000.00
5	1	5	Matang	1	30000.00
6	1	5	Matang	2	30000.00
7	1	1	Frozen	1	18000.00
8	1	3	Frozen	2	26000.00
9	1	4	Matang	2	23000.00
10	1	5	Frozen	1	28000.00
19	1	1	Matang	1	20000.00
\.


--
-- TOC entry 5092 (class 0 OID 16996)
-- Dependencies: 230
-- Data for Name: orders; Type: TABLE DATA; Schema: lab_simple; Owner: postgres
--

COPY lab_simple.orders (id_order, id_customer, id_employee, tanggal_order, status_order, catatan) FROM stdin;
1	1	1	2026-11-01 09:00:00	Selesai	Pesanan pertama
2	2	2	2026-11-01 10:00:00	Diproses	Pesanan reguler
3	3	3	2026-11-02 11:00:00	Pending	Menunggu konfirmasi
4	4	4	2026-11-02 12:00:00	Selesai	Pesanan keluarga
5	5	5	2026-11-03 13:00:00	Dibatalkan	Pesanan dibatalkan
6	1	1	2026-11-04 09:00:00	Selesai	Pesanan ulang
7	2	2	2026-11-04 10:00:00	Diproses	Pesanan tambahan
8	3	3	2026-11-05 11:00:00	Pending	Menunggu pembayaran
9	4	4	2026-11-05 12:00:00	Selesai	Pesanan online
10	5	5	2026-11-06 13:00:00	Selesai	Pesanan terakhir
19	5	3	2026-12-07 16:26:00	Selesai	\N
\.


--
-- TOC entry 5083 (class 0 OID 16921)
-- Dependencies: 221
-- Data for Name: owner; Type: TABLE DATA; Schema: lab_simple; Owner: postgres
--

COPY lab_simple.owner (id_owner, nama, no_hp, email) FROM stdin;
1	Budi Santoso	081234567801	budi@gmail.com
2	Andi Wijaya	081234567802	andi@gmail.com
3	Siti Rahma	081234567803	siti@gmail.com
4	Dewi Lestari	081234567804	dewi@gmail.com
5	Rizky Pratama	081234567805	rizky@gmail.com
\.


--
-- TOC entry 5094 (class 0 OID 17023)
-- Dependencies: 232
-- Data for Name: payment; Type: TABLE DATA; Schema: lab_simple; Owner: postgres
--

COPY lab_simple.payment (id_payment, id_order, tanggal_bayar, jumlah, metode_pembayaran, status) FROM stdin;
1	1	2026-11-01 09:10:00	40000.00	Transfer	Lunas
2	2	2026-11-01 10:10:00	50000.00	QRIS	Lunas
3	3	\N	56000.00	Transfer	Pending
4	4	2026-11-02 12:10:00	46000.00	Tunai	Lunas
5	5	\N	30000.00	QRIS	Pending
6	6	2026-11-04 09:10:00	60000.00	Transfer	Lunas
7	7	2026-11-04 10:10:00	25000.00	QRIS	Lunas
8	8	\N	56000.00	Transfer	Pending
9	9	2026-11-05 12:10:00	46000.00	Tunai	Lunas
10	10	2026-11-06 13:10:00	30000.00	QRIS	Lunas
16	19	2026-12-07 22:30:00	20000.00	QRIS	Lunas
\.


--
-- TOC entry 5089 (class 0 OID 16961)
-- Dependencies: 227
-- Data for Name: product; Type: TABLE DATA; Schema: lab_simple; Owner: postgres
--

COPY lab_simple.product (id_product, nama_produk, deskripsi, status_aktif) FROM stdin;
1	Dimsum Ayam	Dimsum ayam original	t
2	Dimsum Udang	Dimsum dengan isian udang	t
3	Dimsum Mentai	Dimsum dengan saus mentai	t
4	Dimsum Keju	Dimsum dengan isian keju	t
5	Dimsum Mozarella	Dimsum dengan keju mozarella	t
\.


--
-- TOC entry 5090 (class 0 OID 16973)
-- Dependencies: 228
-- Data for Name: product_variant; Type: TABLE DATA; Schema: lab_simple; Owner: postgres
--

COPY lab_simple.product_variant (id_product, kondisi, ukuran_porsi, harga, stok, kapasitas_harian) FROM stdin;
1	Matang	Isi 4	20000.00	50	100
1	Frozen	Isi 4	18000.00	40	80
2	Matang	Isi 4	25000.00	35	70
2	Frozen	Isi 4	22000.00	30	60
3	Matang	Isi 4	28000.00	25	50
3	Frozen	Isi 4	26000.00	20	40
4	Matang	Isi 4	23000.00	30	60
4	Frozen	Isi 4	21000.00	25	50
5	Matang	Isi 4	30000.00	20	40
5	Frozen	Isi 4	28000.00	15	30
\.


--
-- TOC entry 5098 (class 0 OID 17093)
-- Dependencies: 236
-- Data for Name: wa_order; Type: TABLE DATA; Schema: lab_simple; Owner: postgres
--

COPY lab_simple.wa_order (id_order, ref_chat, waktu_chat_masuk) FROM stdin;
1	WA-001	2026-11-01 08:50:00
2	WA-002	2026-11-01 09:50:00
3	WA-003	2026-11-02 10:50:00
4	WA-004	2026-11-02 11:50:00
5	WA-005	2026-11-03 12:50:00
\.


--
-- TOC entry 5112 (class 0 OID 0)
-- Dependencies: 224
-- Name: customer_id_customer_seq; Type: SEQUENCE SET; Schema: lab_simple; Owner: postgres
--

SELECT pg_catalog.setval('lab_simple.customer_id_customer_seq', 6, true);


--
-- TOC entry 5113 (class 0 OID 0)
-- Dependencies: 233
-- Name: delivery_id_delivery_seq; Type: SEQUENCE SET; Schema: lab_simple; Owner: postgres
--

SELECT pg_catalog.setval('lab_simple.delivery_id_delivery_seq', 5, true);


--
-- TOC entry 5114 (class 0 OID 0)
-- Dependencies: 222
-- Name: employee_id_employee_seq; Type: SEQUENCE SET; Schema: lab_simple; Owner: postgres
--

SELECT pg_catalog.setval('lab_simple.employee_id_employee_seq', 5, true);


--
-- TOC entry 5115 (class 0 OID 0)
-- Dependencies: 229
-- Name: orders_id_order_seq; Type: SEQUENCE SET; Schema: lab_simple; Owner: postgres
--

SELECT pg_catalog.setval('lab_simple.orders_id_order_seq', 19, true);


--
-- TOC entry 5116 (class 0 OID 0)
-- Dependencies: 220
-- Name: owner_id_owner_seq; Type: SEQUENCE SET; Schema: lab_simple; Owner: postgres
--

SELECT pg_catalog.setval('lab_simple.owner_id_owner_seq', 5, true);


--
-- TOC entry 5117 (class 0 OID 0)
-- Dependencies: 231
-- Name: payment_id_payment_seq; Type: SEQUENCE SET; Schema: lab_simple; Owner: postgres
--

SELECT pg_catalog.setval('lab_simple.payment_id_payment_seq', 16, true);


--
-- TOC entry 5118 (class 0 OID 0)
-- Dependencies: 226
-- Name: product_id_product_seq; Type: SEQUENCE SET; Schema: lab_simple; Owner: postgres
--

SELECT pg_catalog.setval('lab_simple.product_id_product_seq', 5, true);


--
-- TOC entry 4893 (class 2606 OID 16959)
-- Name: customer customer_no_wa_key; Type: CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.customer
    ADD CONSTRAINT customer_no_wa_key UNIQUE (no_wa);


--
-- TOC entry 4895 (class 2606 OID 16957)
-- Name: customer customer_pkey; Type: CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.customer
    ADD CONSTRAINT customer_pkey PRIMARY KEY (id_customer);


--
-- TOC entry 4912 (class 2606 OID 17063)
-- Name: delivery delivery_id_order_key; Type: CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.delivery
    ADD CONSTRAINT delivery_id_order_key UNIQUE (id_order);


--
-- TOC entry 4914 (class 2606 OID 17061)
-- Name: delivery delivery_pkey; Type: CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.delivery
    ADD CONSTRAINT delivery_pkey PRIMARY KEY (id_delivery);


--
-- TOC entry 4891 (class 2606 OID 16943)
-- Name: employee employee_pkey; Type: CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.employee
    ADD CONSTRAINT employee_pkey PRIMARY KEY (id_employee);


--
-- TOC entry 4922 (class 2606 OID 17116)
-- Name: gojek_order gojek_order_id_gofood_key; Type: CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.gojek_order
    ADD CONSTRAINT gojek_order_id_gofood_key UNIQUE (id_gofood);


--
-- TOC entry 4924 (class 2606 OID 17114)
-- Name: gojek_order gojek_order_pkey; Type: CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.gojek_order
    ADD CONSTRAINT gojek_order_pkey PRIMARY KEY (id_order);


--
-- TOC entry 4918 (class 2606 OID 17082)
-- Name: order_item order_item_pkey; Type: CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.order_item
    ADD CONSTRAINT order_item_pkey PRIMARY KEY (id_order, no_baris);


--
-- TOC entry 4905 (class 2606 OID 17011)
-- Name: orders orders_pkey; Type: CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.orders
    ADD CONSTRAINT orders_pkey PRIMARY KEY (id_order);


--
-- TOC entry 4887 (class 2606 OID 16931)
-- Name: owner owner_email_key; Type: CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.owner
    ADD CONSTRAINT owner_email_key UNIQUE (email);


--
-- TOC entry 4889 (class 2606 OID 16929)
-- Name: owner owner_pkey; Type: CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.owner
    ADD CONSTRAINT owner_pkey PRIMARY KEY (id_owner);


--
-- TOC entry 4908 (class 2606 OID 17039)
-- Name: payment payment_id_order_key; Type: CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.payment
    ADD CONSTRAINT payment_id_order_key UNIQUE (id_order);


--
-- TOC entry 4910 (class 2606 OID 17037)
-- Name: payment payment_pkey; Type: CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.payment
    ADD CONSTRAINT payment_pkey PRIMARY KEY (id_payment);


--
-- TOC entry 4898 (class 2606 OID 16972)
-- Name: product product_pkey; Type: CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.product
    ADD CONSTRAINT product_pkey PRIMARY KEY (id_product);


--
-- TOC entry 4900 (class 2606 OID 16989)
-- Name: product_variant product_variant_pkey; Type: CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.product_variant
    ADD CONSTRAINT product_variant_pkey PRIMARY KEY (id_product, kondisi);


--
-- TOC entry 4920 (class 2606 OID 17099)
-- Name: wa_order wa_order_pkey; Type: CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.wa_order
    ADD CONSTRAINT wa_order_pkey PRIMARY KEY (id_order);


--
-- TOC entry 4915 (class 1259 OID 17128)
-- Name: idx_delivery_status; Type: INDEX; Schema: lab_simple; Owner: postgres
--

CREATE INDEX idx_delivery_status ON lab_simple.delivery USING btree (status_pengiriman);


--
-- TOC entry 4916 (class 1259 OID 17125)
-- Name: idx_order_item_product; Type: INDEX; Schema: lab_simple; Owner: postgres
--

CREATE INDEX idx_order_item_product ON lab_simple.order_item USING btree (id_product, kondisi);


--
-- TOC entry 4901 (class 1259 OID 17124)
-- Name: idx_orders_customer; Type: INDEX; Schema: lab_simple; Owner: postgres
--

CREATE INDEX idx_orders_customer ON lab_simple.orders USING btree (id_customer);


--
-- TOC entry 4902 (class 1259 OID 17123)
-- Name: idx_orders_status; Type: INDEX; Schema: lab_simple; Owner: postgres
--

CREATE INDEX idx_orders_status ON lab_simple.orders USING btree (status_order);


--
-- TOC entry 4903 (class 1259 OID 17122)
-- Name: idx_orders_tanggal; Type: INDEX; Schema: lab_simple; Owner: postgres
--

CREATE INDEX idx_orders_tanggal ON lab_simple.orders USING btree (tanggal_order);


--
-- TOC entry 4906 (class 1259 OID 17127)
-- Name: idx_payment_status; Type: INDEX; Schema: lab_simple; Owner: postgres
--

CREATE INDEX idx_payment_status ON lab_simple.payment USING btree (status);


--
-- TOC entry 4896 (class 1259 OID 17126)
-- Name: idx_product_nama; Type: INDEX; Schema: lab_simple; Owner: postgres
--

CREATE INDEX idx_product_nama ON lab_simple.product USING btree (nama_produk);


--
-- TOC entry 4930 (class 2606 OID 17064)
-- Name: delivery delivery_id_order_fkey; Type: FK CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.delivery
    ADD CONSTRAINT delivery_id_order_fkey FOREIGN KEY (id_order) REFERENCES lab_simple.orders(id_order);


--
-- TOC entry 4925 (class 2606 OID 16944)
-- Name: employee employee_id_owner_fkey; Type: FK CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.employee
    ADD CONSTRAINT employee_id_owner_fkey FOREIGN KEY (id_owner) REFERENCES lab_simple.owner(id_owner);


--
-- TOC entry 4934 (class 2606 OID 17117)
-- Name: gojek_order gojek_order_id_order_fkey; Type: FK CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.gojek_order
    ADD CONSTRAINT gojek_order_id_order_fkey FOREIGN KEY (id_order) REFERENCES lab_simple.orders(id_order);


--
-- TOC entry 4931 (class 2606 OID 17083)
-- Name: order_item order_item_id_order_fkey; Type: FK CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.order_item
    ADD CONSTRAINT order_item_id_order_fkey FOREIGN KEY (id_order) REFERENCES lab_simple.orders(id_order);


--
-- TOC entry 4932 (class 2606 OID 17088)
-- Name: order_item order_item_id_product_kondisi_fkey; Type: FK CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.order_item
    ADD CONSTRAINT order_item_id_product_kondisi_fkey FOREIGN KEY (id_product, kondisi) REFERENCES lab_simple.product_variant(id_product, kondisi);


--
-- TOC entry 4927 (class 2606 OID 17012)
-- Name: orders orders_id_customer_fkey; Type: FK CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.orders
    ADD CONSTRAINT orders_id_customer_fkey FOREIGN KEY (id_customer) REFERENCES lab_simple.customer(id_customer);


--
-- TOC entry 4928 (class 2606 OID 17017)
-- Name: orders orders_id_employee_fkey; Type: FK CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.orders
    ADD CONSTRAINT orders_id_employee_fkey FOREIGN KEY (id_employee) REFERENCES lab_simple.employee(id_employee);


--
-- TOC entry 4929 (class 2606 OID 17040)
-- Name: payment payment_id_order_fkey; Type: FK CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.payment
    ADD CONSTRAINT payment_id_order_fkey FOREIGN KEY (id_order) REFERENCES lab_simple.orders(id_order);


--
-- TOC entry 4926 (class 2606 OID 16990)
-- Name: product_variant product_variant_id_product_fkey; Type: FK CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.product_variant
    ADD CONSTRAINT product_variant_id_product_fkey FOREIGN KEY (id_product) REFERENCES lab_simple.product(id_product);


--
-- TOC entry 4933 (class 2606 OID 17100)
-- Name: wa_order wa_order_id_order_fkey; Type: FK CONSTRAINT; Schema: lab_simple; Owner: postgres
--

ALTER TABLE ONLY lab_simple.wa_order
    ADD CONSTRAINT wa_order_id_order_fkey FOREIGN KEY (id_order) REFERENCES lab_simple.orders(id_order);


-- Completed on 2026-12-07 23:28:50

--
-- PostgreSQL database dump complete
--

\unrestrict SakXkNRVzQebcCbKVnWajQVST60Yly3yl2ScEpL1zIPZWBOwkc1eQ59V2QQxdCC

