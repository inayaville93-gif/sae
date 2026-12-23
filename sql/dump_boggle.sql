--
-- PostgreSQL database dump
--

\restrict h7QdNHGtUdvQfFeo4OMPISucprgtqSpcac143VUcReJf7LQTDnv83T61cb9sdhK

-- Dumped from database version 18.6 (Ubuntu 18.6-0ubuntu0.26.04.1)
-- Dumped by pg_dump version 18.6 (Ubuntu 18.6-0ubuntu0.26.04.1)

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
-- Name: afficher_partie(integer); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.afficher_partie(numero integer) RETURNS TABLE(pseudo text, score integer, mots jsonb, gagnant boolean)
    LANGUAGE sql
    AS $$
    SELECT joueur->>'pseudo',
           (joueur->>'score')::INT,
           joueur->'mots',
           (joueur->>'id_user')::INT = (donnees->>'gagnant')::INT
    FROM Partie, jsonb_array_elements(donnees->'joueurs') AS joueur
    WHERE id_partie = numero;
$$;


SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: jouer; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jouer (
    id_user integer NOT NULL,
    id_partie integer NOT NULL
);


--
-- Name: partie; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.partie (
    id_partie integer NOT NULL,
    date_partie timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    donnees jsonb NOT NULL
);


--
-- Name: partie_id_partie_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.partie_id_partie_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: partie_id_partie_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.partie_id_partie_seq OWNED BY public.partie.id_partie;


--
-- Name: reinitialisation; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.reinitialisation (
    id_reinit integer NOT NULL,
    id_user integer NOT NULL,
    token_hash character varying(64) NOT NULL,
    expiration timestamp without time zone NOT NULL,
    utilise boolean DEFAULT false NOT NULL
);


--
-- Name: reinitialisation_id_reinit_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.reinitialisation_id_reinit_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: reinitialisation_id_reinit_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.reinitialisation_id_reinit_seq OWNED BY public.reinitialisation.id_reinit;


--
-- Name: utilisateur; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.utilisateur (
    id_user integer NOT NULL,
    pseudo character varying(30) NOT NULL,
    mdp_hash character varying(255) NOT NULL,
    date_inscription timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    profil_public boolean DEFAULT true NOT NULL,
    image character varying(255),
    adresse_mail character varying(100) NOT NULL
);


--
-- Name: utilisateur_id_user_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.utilisateur_id_user_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: utilisateur_id_user_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.utilisateur_id_user_seq OWNED BY public.utilisateur.id_user;


--
-- Name: partie id_partie; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.partie ALTER COLUMN id_partie SET DEFAULT nextval('public.partie_id_partie_seq'::regclass);


--
-- Name: reinitialisation id_reinit; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reinitialisation ALTER COLUMN id_reinit SET DEFAULT nextval('public.reinitialisation_id_reinit_seq'::regclass);


--
-- Name: utilisateur id_user; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.utilisateur ALTER COLUMN id_user SET DEFAULT nextval('public.utilisateur_id_user_seq'::regclass);


--
-- Data for Name: jouer; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.jouer (id_user, id_partie) FROM stdin;
1	1
2	1
2	2
3	2
\.


--
-- Data for Name: partie; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.partie (id_partie, date_partie, donnees) FROM stdin;
1	2026-12-23 21:28:24.563895	{"grille": {"cases": ["G", "A", "I", "R", "R", "U", "V", "E", "QU", "E", "O", "T", "A", "S", "M", "J"], "hauteur": 4, "largeur": 4}, "gagnant": 1, "joueurs": [{"mots": ["OUI", "VIE", "VIRE"], "score": 3, "pseudo": "pierre", "id_user": 1}, {"mots": ["QUE", "VIE"], "score": 2, "pseudo": "lou", "id_user": 2}], "parametres": {"langue": "fr", "duree_sec": 180, "taille_min": 3}}
2	2026-12-23 21:28:24.569487	{"grille": {"cases": ["G", "A", "I", "R", "R", "U", "V", "E", "QU", "E", "O", "T", "A", "S", "M", "J"], "hauteur": 4, "largeur": 4}, "gagnant": 2, "joueurs": [{"mots": ["OUI", "VIE", "VIRE"], "score": 3, "pseudo": "lou", "id_user": 2}, {"mots": ["QUE", "VIE"], "score": 2, "pseudo": "jean", "id_user": 3}], "parametres": {"langue": "fr", "duree_sec": 180, "taille_min": 3}}
\.


--
-- Data for Name: reinitialisation; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.reinitialisation (id_reinit, id_user, token_hash, expiration, utilise) FROM stdin;
\.


--
-- Data for Name: utilisateur; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.utilisateur (id_user, pseudo, mdp_hash, date_inscription, profil_public, image, adresse_mail) FROM stdin;
1	pierre	$2y$12$h5JOCReLTVIYx/FZiVYxvemYJGl.R0sp0mO7PdkX61V3xleSIHGUK	2026-12-23 21:28:24.551412	t	\N	pierre@mail.com
2	lou	$2y$12$HBxOLmhp6VV1ho74n3wiTOpI7aNY.nV/zBsVE1PhS.Co31SOTuRn.	2026-12-23 21:28:24.557492	t	\N	lou@mail.com
3	jean	$2y$12$FqbA3USs1nwL2aizSu4XJuoYMxvNOqG47vhn/OrCZsQF5MpcwowIO	2026-12-23 21:28:24.561695	t	\N	jean@mail.com
\.


--
-- Name: partie_id_partie_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.partie_id_partie_seq', 2, true);


--
-- Name: reinitialisation_id_reinit_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.reinitialisation_id_reinit_seq', 1, false);


--
-- Name: utilisateur_id_user_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.utilisateur_id_user_seq', 3, true);


--
-- Name: jouer jouer_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jouer
    ADD CONSTRAINT jouer_pkey PRIMARY KEY (id_user, id_partie);


--
-- Name: partie partie_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.partie
    ADD CONSTRAINT partie_pkey PRIMARY KEY (id_partie);


--
-- Name: reinitialisation reinitialisation_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reinitialisation
    ADD CONSTRAINT reinitialisation_pkey PRIMARY KEY (id_reinit);


--
-- Name: reinitialisation reinitialisation_token_hash_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reinitialisation
    ADD CONSTRAINT reinitialisation_token_hash_key UNIQUE (token_hash);


--
-- Name: utilisateur utilisateur_adresse_mail_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.utilisateur
    ADD CONSTRAINT utilisateur_adresse_mail_key UNIQUE (adresse_mail);


--
-- Name: utilisateur utilisateur_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.utilisateur
    ADD CONSTRAINT utilisateur_pkey PRIMARY KEY (id_user);


--
-- Name: utilisateur utilisateur_pseudo_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.utilisateur
    ADD CONSTRAINT utilisateur_pseudo_key UNIQUE (pseudo);


--
-- Name: idx_jouer_partie; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_jouer_partie ON public.jouer USING btree (id_partie);


--
-- Name: idx_partie_donnees; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_partie_donnees ON public.partie USING gin (donnees);


--
-- Name: jouer jouer_id_partie_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jouer
    ADD CONSTRAINT jouer_id_partie_fkey FOREIGN KEY (id_partie) REFERENCES public.partie(id_partie);


--
-- Name: jouer jouer_id_user_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jouer
    ADD CONSTRAINT jouer_id_user_fkey FOREIGN KEY (id_user) REFERENCES public.utilisateur(id_user);


--
-- Name: reinitialisation reinitialisation_id_user_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reinitialisation
    ADD CONSTRAINT reinitialisation_id_user_fkey FOREIGN KEY (id_user) REFERENCES public.utilisateur(id_user);


--
-- PostgreSQL database dump complete
--

\unrestrict h7QdNHGtUdvQfFeo4OMPISucprgtqSpcac143VUcReJf7LQTDnv83T61cb9sdhK

