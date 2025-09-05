--
-- PostgreSQL database dump
--

-- Dumped from database version 15.12
-- Dumped by pg_dump version 15.12

-- Started on 2025-06-15 05:30:20

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- TOC entry 261 (class 1255 OID 43980)
-- Name: enregistrer_paiement_client(integer, character varying); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.enregistrer_paiement_client(p_id_achat integer, p_type_paiement character varying) RETURNS void
    LANGUAGE plpgsql
    AS $$
DECLARE
    v_montant NUMERIC;
    v_id_compte INTEGER;
BEGIN
    -- Récupérer le montant à payer depuis mouvementstock
    SELECT SUM(montant_sortie) INTO v_montant
    FROM mouvementstock
    WHERE id_produit IN (SELECT id_produit FROM concernne WHERE idachat = p_id_achat);

    -- Vérifier si un montant a été trouvé
    IF v_montant IS NULL OR v_montant <= 0 THEN
        RAISE EXCEPTION 'Aucun montant à payer trouvé pour l''achat ID %', p_id_achat;
    END IF;

    -- Récupérer le compte de l'entreprise (supposons qu'il n'y a qu'un seul compte)
    SELECT idcompte INTO v_id_compte FROM compte_structure WHERE statut = 'actif' LIMIT 1;

    -- Insérer le paiement du client
    INSERT INTO paiement_client (idachat, montant, date, statut, type_paiement)
    VALUES (p_id_achat, v_montant, CURRENT_DATE, 'validé', p_type_paiement);

    -- Mettre à jour le solde du compte
    UPDATE compte_structure SET solde = solde + v_montant WHERE idcompte = v_id_compte;

    -- Enregistrer l'opération sur le compte
    INSERT INTO operation_compte (idcompte, type_operation, sens, montant, description)
    VALUES (v_id_compte, 'vente', 'entree', v_montant, 'Paiement pour achat ID ' || p_id_achat);
END;
$$;


ALTER FUNCTION public.enregistrer_paiement_client(p_id_achat integer, p_type_paiement character varying) OWNER TO postgres;

--
-- TOC entry 259 (class 1255 OID 43977)
-- Name: enregistrer_paiement_client(integer, numeric, character varying); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.enregistrer_paiement_client(p_id_achat integer, p_montant numeric, p_type_paiement character varying) RETURNS void
    LANGUAGE plpgsql
    AS $$
DECLARE
    v_id_compte INTEGER;
BEGIN
    -- Récupérer le compte de l'entreprise (supposons qu'il n'y a qu'un seul compte)
    SELECT idcompte INTO v_id_compte FROM compte_structure WHERE statut = 'actif' LIMIT 1;

    -- Insérer le paiement du client
    INSERT INTO paiement_client (idachat, montant, date, statut, type_paiement)
    VALUES (p_id_achat, p_montant, CURRENT_DATE, 'validé', p_type_paiement);

    -- Mettre à jour le solde du compte
    UPDATE compte_structure SET solde = solde + p_montant WHERE idcompte = v_id_compte;

    -- Enregistrer l'opération sur le compte
    INSERT INTO operation_compte (idcompte, type_operation, sens, montant, description)
    VALUES (v_id_compte, 'vente', 'entree', p_montant, 'Paiement pour achat ID ' || p_id_achat);
END;
$$;


ALTER FUNCTION public.enregistrer_paiement_client(p_id_achat integer, p_montant numeric, p_type_paiement character varying) OWNER TO postgres;

--
-- TOC entry 262 (class 1255 OID 43981)
-- Name: enregistrer_paiement_fournisseur(integer, character varying); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.enregistrer_paiement_fournisseur(p_id_commande integer, p_type_paiement character varying) RETURNS void
    LANGUAGE plpgsql
    AS $$
DECLARE
    v_montant NUMERIC;
    v_id_compte INTEGER;
BEGIN
    -- Récupérer le montant à payer depuis mouvementstock
    SELECT SUM(montant_entree) INTO v_montant
    FROM mouvementstock
    WHERE id_produit IN (SELECT id_produit FROM concernne WHERE idachat = p_id_commande);

    -- Vérifier si un montant a été trouvé
    IF v_montant IS NULL OR v_montant <= 0 THEN
        RAISE EXCEPTION 'Aucun montant à payer trouvé pour la commande ID %', p_id_commande;
    END IF;

    -- Récupérer le compte de l'entreprise (supposons qu'il n'y a qu'un seul compte)
    SELECT idcompte INTO v_id_compte FROM compte_structure WHERE statut = 'actif' LIMIT 1;

    -- Insérer le paiement du fournisseur
    INSERT INTO paiement_fournisseur (idcommande, montant, date, statut, type_paiement)
    VALUES (p_id_commande, v_montant, CURRENT_DATE, 'validé', p_type_paiement);

    -- Mettre à jour le solde du compte
    UPDATE compte_structure SET solde = solde - v_montant WHERE idcompte = v_id_compte;

    -- Enregistrer l'opération sur le compte
    INSERT INTO operation_compte (idcompte, type_operation, sens, montant, description)
    VALUES (v_id_compte, 'achat', 'sortie', v_montant, 'Paiement pour commande ID ' || p_id_commande);
END;
$$;


ALTER FUNCTION public.enregistrer_paiement_fournisseur(p_id_commande integer, p_type_paiement character varying) OWNER TO postgres;

--
-- TOC entry 258 (class 1255 OID 43978)
-- Name: enregistrer_paiement_fournisseur(integer, numeric, character varying); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.enregistrer_paiement_fournisseur(p_id_commande integer, p_montant numeric, p_type_paiement character varying) RETURNS void
    LANGUAGE plpgsql
    AS $$
DECLARE
    v_id_compte INTEGER;
BEGIN
    -- Récupérer le compte de l'entreprise
    SELECT idcompte INTO v_id_compte FROM compte_structure WHERE statut = 'actif' LIMIT 1;

    -- Insérer le paiement du fournisseur
    INSERT INTO paiement_fournisseur (idcommande, montant, date, statut, type_paiement)
    VALUES (p_id_commande, p_montant, CURRENT_DATE, 'validé', p_type_paiement);

    -- Mettre à jour le solde du compte
    UPDATE compte_structure SET solde = solde - p_montant WHERE idcompte = v_id_compte;

    -- Enregistrer l'opération sur le compte
    INSERT INTO operation_compte (idcompte, type_operation, sens, montant, description)
    VALUES (v_id_compte, 'achat', 'sortie', p_montant, 'Paiement pour commande ID ' || p_id_commande);
END;
$$;


ALTER FUNCTION public.enregistrer_paiement_fournisseur(p_id_commande integer, p_montant numeric, p_type_paiement character varying) OWNER TO postgres;

--
-- TOC entry 260 (class 1255 OID 43866)
-- Name: trg_achat_maj_stock(); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.trg_achat_maj_stock() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
DECLARE
    produit_quantite NUMERIC;
    achat_quantite NUMERIC;
    prix_unitaire NUMERIC;
    derniere_quantite NUMERIC;
BEGIN
    -- Récupérer la quantité de l'achat
    SELECT a.quantite, a.pu INTO achat_quantite, prix_unitaire 
    FROM achat a WHERE a.idachat = NEW.idachat;

    -- Récupérer la quantité en stock du produit
    SELECT quantite_finale INTO produit_quantite FROM produit WHERE id_produit = NEW.id_produit;

    -- Vérifier si la quantité en stock est suffisante
    IF produit_quantite < achat_quantite THEN
        RAISE EXCEPTION 'Stock insuffisant pour le produit %', NEW.id_produit;
    END IF;

    -- Mettre à jour la quantité du produit en stock
    UPDATE produit SET quantite_finale = quantite_finale - achat_quantite WHERE id_produit = NEW.id_produit;

    -- Récupérer la dernière quantité de mouvement pour le produit
    SELECT COALESCE(SUM(quantite), 0) INTO derniere_quantite
    FROM mouvementstock
    WHERE id_produit = NEW.id_produit;

    -- Insérer un mouvement de stock pour la vente
    INSERT INTO mouvementstock (id_produit, entre, sortie, quantite, PU, montant_entree, montant_sortie, date, intitule)
    VALUES (NEW.id_produit, 0, achat_quantite, derniere_quantite + achat_quantite, prix_unitaire, 
            0, achat_quantite * prix_unitaire, CURRENT_DATE, 
            'Vente produit #' || NEW.idachat);

    RETURN NEW;
END;
$$;


ALTER FUNCTION public.trg_achat_maj_stock() OWNER TO postgres;

--
-- TOC entry 266 (class 1255 OID 43986)
-- Name: trg_after_delete_produit_fils(); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.trg_after_delete_produit_fils() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
DECLARE
    parent produit%ROWTYPE;
BEGIN
    -- Récupérer le produit parent correspondant
    SELECT * INTO parent FROM produit WHERE id_produit = (SELECT id_produit_parent FROM fractionnement WHERE id_produit = OLD.id_produit LIMIT 1);
    
    IF NOT FOUND THEN
        RAISE EXCEPTION 'Produit parent introuvable pour le produit fils %', OLD.id_produit;
    END IF;

    -- Mise à jour du stock du produit parent
    UPDATE produit
    SET quantite_finale = quantite_finale + OLD.quantite_finale
    WHERE id_produit = parent.id_produit;

    RETURN OLD;
END;
$$;


ALTER FUNCTION public.trg_after_delete_produit_fils() OWNER TO postgres;

--
-- TOC entry 264 (class 1255 OID 43674)
-- Name: trg_after_fractionnement(); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.trg_after_fractionnement() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
DECLARE
    parent produit%ROWTYPE;
    condi conditionnement%ROWTYPE;
    qte_fils NUMERIC;
    new_id INTEGER;
BEGIN
    SELECT * INTO parent FROM produit WHERE id_produit = NEW.id_produit_parent;
    SELECT * INTO condi FROM conditionnement WHERE idcondi = NEW.idcondi;

    -- Calcul de la quantité du produit fils générée
    qte_fils := NEW.quantite_parent * (parent.capacite );

    -- Mise à jour du stock du produit source
    UPDATE produit
    SET quantite_finale = quantite_finale - NEW.quantite_parent
    WHERE id_produit = NEW.id_produit_parent;

    -- Insertion du produit fils (copie du parent avec prix/capacite/unité du conditionnement)
    INSERT INTO produit_fils(ref, nom, prix_unitaire, quantite_initiale, quantite_finale,
                        seuil_alerte, capacite, date, unite)
    VALUES (
        parent.ref || '_F' || NEW.id,  -- Référence dérivée
        parent.nom || ' - ' || condi.nom_conditionnement,
        condi.prix_unitaire,
        qte_fils,
        qte_fils,
        parent.seuil_alerte,
        condi.capacite,
        CURRENT_DATE,
        condi.unite
    )
    RETURNING id_produit INTO new_id;

    -- Enregistrement dans produit_fils
    

    RETURN NEW;
END;
$$;


ALTER FUNCTION public.trg_after_fractionnement() OWNER TO postgres;

--
-- TOC entry 265 (class 1255 OID 43804)
-- Name: trg_livre_maj_stock_et_commande(); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.trg_livre_maj_stock_et_commande() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
DECLARE
    qte_commande NUMERIC;
    qte_livree_cumulee NUMERIC;
    prix_unitaire NUMERIC;
    derniere_quantite NUMERIC;
BEGIN
    -- Récupérer la quantité commandée et le prix unitaire
    SELECT c.qte, c.pu INTO qte_commande, prix_unitaire 
    FROM commande c
    WHERE c.idcommande = NEW.idcommande;

    IF NOT FOUND THEN
        RAISE EXCEPTION 'Commande % introuvable', NEW.idcommande;
    END IF;

    -- Calculer la quantité totale déjà livrée pour cette commande
    SELECT COALESCE(SUM(l.quantite_livree), 0) + NEW.quantite_livree
    INTO qte_livree_cumulee
    FROM livre l
    WHERE l.idcommande = NEW.idcommande;

    -- Mettre à jour la quantité du produit
    UPDATE produit SET quantite_finale = quantite_finale + NEW.quantite_livree
    WHERE id_produit = (SELECT id_produit FROM commande WHERE idcommande = NEW.idcommande LIMIT 1);

    -- Récupérer la dernière quantité dans mouvementstock pour ce produit
    SELECT COALESCE(SUM(quantite), 0)
    INTO derniere_quantite
    FROM mouvementstock
    WHERE id_produit = (SELECT id_produit FROM commande WHERE idcommande = NEW.idcommande LIMIT 1);

    -- Insérer un mouvement de stock
    INSERT INTO mouvementstock (id_produit, entre, sortie, quantite, PU, montant_entree, montant_sortie, date, intitule)
    VALUES ((SELECT id_produit FROM commande WHERE idcommande = NEW.idcommande LIMIT 1), 
            NEW.quantite_livree, 0, 
            derniere_quantite + NEW.quantite_livree,  -- Nouvelle quantité cumulée
            prix_unitaire, 
            NEW.quantite_livree * prix_unitaire, 0, CURRENT_DATE, 
            'Livraison commande #' || NEW.idcommande);

    -- Mettre à jour le statut de la commande en fonction de la quantité livrée
    IF qte_livree_cumulee < qte_commande THEN
        UPDATE commande SET statut = 'partielle' WHERE idcommande = NEW.idcommande;
    ELSIF qte_livree_cumulee >= qte_commande THEN
        UPDATE commande SET statut = 'livrée' WHERE idcommande = NEW.idcommande;
    END IF;

    RETURN NEW;
END;
$$;


ALTER FUNCTION public.trg_livre_maj_stock_et_commande() OWNER TO postgres;

--
-- TOC entry 263 (class 1255 OID 43982)
-- Name: trg_update_conditionnement(); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.trg_update_conditionnement() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
BEGIN
    -- Mettre à jour les fractionnements associés
    UPDATE fractionnement
    SET idcondi = NEW.idcondi
    WHERE idcondi = OLD.idcondi;

    -- Mettre à jour les produits fils associés
    UPDATE produit_fils
    SET prix_unitaire = NEW.prix_unitaire,
        capacite = NEW.capacite,
        unite = NEW.unite
    WHERE id_produit IN (
        SELECT id_produit_parent FROM fractionnement WHERE idcondi = OLD.idcondi
    );

    RETURN NEW;
END;
$$;


ALTER FUNCTION public.trg_update_conditionnement() OWNER TO postgres;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 237 (class 1259 OID 43870)
-- Name: achat; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.achat (
    idachat integer NOT NULL,
    idclient integer,
    idgestionnaire integer,
    date date,
    quantite numeric,
    pu numeric,
    statut character varying(20) DEFAULT 'en attente'::character varying,
    type_paiement character varying(20),
    CONSTRAINT achat_pu_check CHECK ((pu >= (0)::numeric)),
    CONSTRAINT achat_quantite_check CHECK ((quantite > (0)::numeric))
);


ALTER TABLE public.achat OWNER TO postgres;

--
-- TOC entry 236 (class 1259 OID 43869)
-- Name: achat_idachat_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.achat_idachat_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.achat_idachat_seq OWNER TO postgres;

--
-- TOC entry 3553 (class 0 OID 0)
-- Dependencies: 236
-- Name: achat_idachat_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.achat_idachat_seq OWNED BY public.achat.idachat;


--
-- TOC entry 233 (class 1259 OID 43807)
-- Name: client; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.client (
    idclient integer NOT NULL,
    nom character varying(128),
    prenom character varying(128),
    email character varying(128),
    telephone character varying(128),
    adresse character varying(128)
);


ALTER TABLE public.client OWNER TO postgres;

--
-- TOC entry 232 (class 1259 OID 43806)
-- Name: client_idclient_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.client_idclient_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.client_idclient_seq OWNER TO postgres;

--
-- TOC entry 3554 (class 0 OID 0)
-- Dependencies: 232
-- Name: client_idclient_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.client_idclient_seq OWNED BY public.client.idclient;


--
-- TOC entry 227 (class 1259 OID 43737)
-- Name: commande; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.commande (
    idcommande integer NOT NULL,
    idgestionnaire integer,
    id_produit integer,
    qte numeric,
    pu numeric,
    date date,
    statut character varying(128),
    CONSTRAINT commande_pu_check CHECK ((pu >= (0)::numeric)),
    CONSTRAINT commande_qte_check CHECK ((qte >= (0)::numeric))
);


ALTER TABLE public.commande OWNER TO postgres;

--
-- TOC entry 226 (class 1259 OID 43736)
-- Name: commande_idcommande_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.commande_idcommande_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.commande_idcommande_seq OWNER TO postgres;

--
-- TOC entry 3555 (class 0 OID 0)
-- Dependencies: 226
-- Name: commande_idcommande_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.commande_idcommande_seq OWNED BY public.commande.idcommande;


--
-- TOC entry 244 (class 1259 OID 43938)
-- Name: compte_structure; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.compte_structure (
    idcompte integer NOT NULL,
    solde numeric DEFAULT 0 NOT NULL,
    devise character varying(10) DEFAULT 'XAF'::character varying NOT NULL,
    date_creation date DEFAULT CURRENT_DATE NOT NULL,
    statut character varying(20) DEFAULT 'actif'::character varying NOT NULL
);


ALTER TABLE public.compte_structure OWNER TO postgres;

--
-- TOC entry 243 (class 1259 OID 43937)
-- Name: compte_structure_idcompte_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.compte_structure_idcompte_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.compte_structure_idcompte_seq OWNER TO postgres;

--
-- TOC entry 3556 (class 0 OID 0)
-- Dependencies: 243
-- Name: compte_structure_idcompte_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.compte_structure_idcompte_seq OWNED BY public.compte_structure.idcompte;


--
-- TOC entry 238 (class 1259 OID 43891)
-- Name: concernne; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.concernne (
    idachat integer NOT NULL,
    id_produit integer NOT NULL
);


ALTER TABLE public.concernne OWNER TO postgres;

--
-- TOC entry 217 (class 1259 OID 43624)
-- Name: conditionnement; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.conditionnement (
    idcondi integer NOT NULL,
    id_produit integer,
    nom_conditionnement character varying(128),
    capacite numeric,
    unite character varying(64),
    prix_unitaire numeric,
    CONSTRAINT conditionnement_capacite_check CHECK ((capacite > (0)::numeric)),
    CONSTRAINT conditionnement_prix_unitaire_check CHECK ((prix_unitaire >= (0)::numeric))
);


ALTER TABLE public.conditionnement OWNER TO postgres;

--
-- TOC entry 216 (class 1259 OID 43623)
-- Name: conditionnement_idcondi_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.conditionnement_idcondi_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.conditionnement_idcondi_seq OWNER TO postgres;

--
-- TOC entry 3557 (class 0 OID 0)
-- Dependencies: 216
-- Name: conditionnement_idcondi_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.conditionnement_idcondi_seq OWNED BY public.conditionnement.idcondi;


--
-- TOC entry 225 (class 1259 OID 43728)
-- Name: fournisseur; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.fournisseur (
    idfournisseur integer NOT NULL,
    nom character varying(128),
    prenom character varying(128),
    email character varying(128),
    telephone character varying(128),
    adresse character varying(128)
);


ALTER TABLE public.fournisseur OWNER TO postgres;

--
-- TOC entry 224 (class 1259 OID 43727)
-- Name: fournisseur_idfournisseur_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.fournisseur_idfournisseur_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.fournisseur_idfournisseur_seq OWNER TO postgres;

--
-- TOC entry 3558 (class 0 OID 0)
-- Dependencies: 224
-- Name: fournisseur_idfournisseur_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.fournisseur_idfournisseur_seq OWNED BY public.fournisseur.idfournisseur;


--
-- TOC entry 219 (class 1259 OID 43640)
-- Name: fractionnement; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.fractionnement (
    id integer NOT NULL,
    id_produit_parent integer,
    idcondi integer,
    quantite_parent numeric,
    CONSTRAINT fractionnement_quantite_parent_check CHECK ((quantite_parent > (0)::numeric))
);


ALTER TABLE public.fractionnement OWNER TO postgres;

--
-- TOC entry 218 (class 1259 OID 43639)
-- Name: fractionnement_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.fractionnement_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.fractionnement_id_seq OWNER TO postgres;

--
-- TOC entry 3559 (class 0 OID 0)
-- Dependencies: 218
-- Name: fractionnement_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.fractionnement_id_seq OWNED BY public.fractionnement.id;


--
-- TOC entry 223 (class 1259 OID 43688)
-- Name: gestionnaire; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.gestionnaire (
    idgestionnaire integer NOT NULL,
    nom character varying(128),
    prenom character varying(128),
    email character varying(128),
    telephone character varying(128),
    password character varying(128),
    adresse character varying(128),
    role character varying(128)
);


ALTER TABLE public.gestionnaire OWNER TO postgres;

--
-- TOC entry 222 (class 1259 OID 43687)
-- Name: gestionnaire_idgestionnaire_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.gestionnaire_idgestionnaire_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.gestionnaire_idgestionnaire_seq OWNER TO postgres;

--
-- TOC entry 3560 (class 0 OID 0)
-- Dependencies: 222
-- Name: gestionnaire_idgestionnaire_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.gestionnaire_idgestionnaire_seq OWNED BY public.gestionnaire.idgestionnaire;


--
-- TOC entry 229 (class 1259 OID 43758)
-- Name: livre; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.livre (
    idlivre integer NOT NULL,
    idfournisseur integer,
    id_produit integer,
    date_reception date,
    statut character varying(64),
    type_livraison character varying(128),
    quantite_livree numeric,
    type_appro character varying(64),
    idcommande integer,
    CONSTRAINT livre_quantite_livree_check CHECK ((quantite_livree >= (0)::numeric))
);


ALTER TABLE public.livre OWNER TO postgres;

--
-- TOC entry 228 (class 1259 OID 43757)
-- Name: livre_idlivre_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.livre_idlivre_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.livre_idlivre_seq OWNER TO postgres;

--
-- TOC entry 3561 (class 0 OID 0)
-- Dependencies: 228
-- Name: livre_idlivre_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.livre_idlivre_seq OWNED BY public.livre.idlivre;


--
-- TOC entry 231 (class 1259 OID 43783)
-- Name: mouvementstock; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.mouvementstock (
    idmouvement integer NOT NULL,
    id_produit integer,
    entre numeric DEFAULT 0,
    sortie numeric DEFAULT 0,
    quantite numeric,
    pu numeric,
    montant_entree numeric,
    montant_sortie numeric,
    date date,
    intitule character varying(128),
    CONSTRAINT mouvementstock_entre_check CHECK ((entre >= (0)::numeric)),
    CONSTRAINT mouvementstock_montant_entree_check CHECK ((montant_entree >= (0)::numeric)),
    CONSTRAINT mouvementstock_montant_sortie_check CHECK ((montant_sortie >= (0)::numeric)),
    CONSTRAINT mouvementstock_pu_check CHECK ((pu >= (0)::numeric)),
    CONSTRAINT mouvementstock_quantite_check CHECK ((quantite >= (0)::numeric)),
    CONSTRAINT mouvementstock_sortie_check CHECK ((sortie >= (0)::numeric))
);


ALTER TABLE public.mouvementstock OWNER TO postgres;

--
-- TOC entry 230 (class 1259 OID 43782)
-- Name: mouvementstock_idmouvement_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.mouvementstock_idmouvement_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.mouvementstock_idmouvement_seq OWNER TO postgres;

--
-- TOC entry 3562 (class 0 OID 0)
-- Dependencies: 230
-- Name: mouvementstock_idmouvement_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.mouvementstock_idmouvement_seq OWNED BY public.mouvementstock.idmouvement;


--
-- TOC entry 246 (class 1259 OID 43951)
-- Name: operation_compte; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.operation_compte (
    idoperation integer NOT NULL,
    idcompte integer,
    type_operation character varying(50) NOT NULL,
    sens character varying(10) NOT NULL,
    montant numeric NOT NULL,
    date_operation timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    description text,
    idpaiement_fournisseur integer,
    idpaiement_client integer,
    CONSTRAINT operation_compte_sens_check CHECK (((sens)::text = ANY ((ARRAY['entree'::character varying, 'sortie'::character varying])::text[]))),
    CONSTRAINT operation_compte_type_operation_check CHECK (((type_operation)::text = ANY ((ARRAY['vente'::character varying, 'achat'::character varying, 'frais'::character varying, 'remboursement'::character varying, 'don'::character varying, 'autre'::character varying])::text[])))
);


ALTER TABLE public.operation_compte OWNER TO postgres;

--
-- TOC entry 245 (class 1259 OID 43950)
-- Name: operation_compte_idoperation_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.operation_compte_idoperation_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.operation_compte_idoperation_seq OWNER TO postgres;

--
-- TOC entry 3563 (class 0 OID 0)
-- Dependencies: 245
-- Name: operation_compte_idoperation_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.operation_compte_idoperation_seq OWNED BY public.operation_compte.idoperation;


--
-- TOC entry 240 (class 1259 OID 43908)
-- Name: paiement_client; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.paiement_client (
    idpaiement_client integer NOT NULL,
    idachat integer,
    montant numeric,
    date date,
    statut character varying(128),
    type_paiement character varying(64),
    CONSTRAINT paiement_client_montant_check CHECK ((montant >= (0)::numeric))
);


ALTER TABLE public.paiement_client OWNER TO postgres;

--
-- TOC entry 239 (class 1259 OID 43907)
-- Name: paiement_client_idpaiement_client_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.paiement_client_idpaiement_client_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.paiement_client_idpaiement_client_seq OWNER TO postgres;

--
-- TOC entry 3564 (class 0 OID 0)
-- Dependencies: 239
-- Name: paiement_client_idpaiement_client_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.paiement_client_idpaiement_client_seq OWNED BY public.paiement_client.idpaiement_client;


--
-- TOC entry 242 (class 1259 OID 43923)
-- Name: paiement_fournisseur; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.paiement_fournisseur (
    idpaiement_fournisseur integer NOT NULL,
    idcommande integer,
    montant numeric,
    date date,
    statut character varying(128),
    type_paiement character varying(64),
    CONSTRAINT paiement_fournisseur_montant_check CHECK ((montant >= (0)::numeric))
);


ALTER TABLE public.paiement_fournisseur OWNER TO postgres;

--
-- TOC entry 241 (class 1259 OID 43922)
-- Name: paiement_fournisseur_idpaiement_fournisseur_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.paiement_fournisseur_idpaiement_fournisseur_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.paiement_fournisseur_idpaiement_fournisseur_seq OWNER TO postgres;

--
-- TOC entry 3565 (class 0 OID 0)
-- Dependencies: 241
-- Name: paiement_fournisseur_idpaiement_fournisseur_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.paiement_fournisseur_idpaiement_fournisseur_seq OWNED BY public.paiement_fournisseur.idpaiement_fournisseur;


--
-- TOC entry 215 (class 1259 OID 43609)
-- Name: produit; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.produit (
    id_produit integer NOT NULL,
    ref character varying(64),
    nom character varying(128) NOT NULL,
    prix_unitaire numeric,
    quantite_initiale numeric,
    quantite_finale numeric,
    seuil_alerte numeric,
    capacite numeric,
    date date DEFAULT CURRENT_DATE,
    unite character varying(64),
    CONSTRAINT produit_capacite_check CHECK ((capacite >= (0)::numeric)),
    CONSTRAINT produit_prix_unitaire_check CHECK ((prix_unitaire >= (0)::numeric)),
    CONSTRAINT produit_quantite_finale_check CHECK ((quantite_finale >= (0)::numeric)),
    CONSTRAINT produit_quantite_initiale_check CHECK ((quantite_initiale >= (0)::numeric)),
    CONSTRAINT produit_seuil_alerte_check CHECK ((seuil_alerte >= (0)::numeric))
);


ALTER TABLE public.produit OWNER TO postgres;

--
-- TOC entry 221 (class 1259 OID 43660)
-- Name: produit_fils; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.produit_fils (
    id_produit integer NOT NULL,
    ref character varying(64),
    nom character varying(128) NOT NULL,
    prix_unitaire numeric,
    quantite_initiale numeric,
    quantite_finale numeric,
    seuil_alerte numeric,
    capacite numeric,
    date date DEFAULT CURRENT_DATE,
    unite character varying(64),
    CONSTRAINT produit_fils_capacite_check CHECK ((capacite >= (0)::numeric)),
    CONSTRAINT produit_fils_prix_unitaire_check CHECK ((prix_unitaire >= (0)::numeric)),
    CONSTRAINT produit_fils_quantite_finale_check CHECK ((quantite_finale >= (0)::numeric)),
    CONSTRAINT produit_fils_quantite_initiale_check CHECK ((quantite_initiale >= (0)::numeric)),
    CONSTRAINT produit_fils_seuil_alerte_check CHECK ((seuil_alerte >= (0)::numeric))
);


ALTER TABLE public.produit_fils OWNER TO postgres;

--
-- TOC entry 220 (class 1259 OID 43659)
-- Name: produit_fils_id_produit_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.produit_fils_id_produit_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.produit_fils_id_produit_seq OWNER TO postgres;

--
-- TOC entry 3566 (class 0 OID 0)
-- Dependencies: 220
-- Name: produit_fils_id_produit_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.produit_fils_id_produit_seq OWNED BY public.produit_fils.id_produit;


--
-- TOC entry 214 (class 1259 OID 43608)
-- Name: produit_id_produit_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.produit_id_produit_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.produit_id_produit_seq OWNER TO postgres;

--
-- TOC entry 3567 (class 0 OID 0)
-- Dependencies: 214
-- Name: produit_id_produit_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.produit_id_produit_seq OWNED BY public.produit.id_produit;


--
-- TOC entry 235 (class 1259 OID 43852)
-- Name: retour_produit; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.retour_produit (
    idretour integer NOT NULL,
    id_produit integer,
    source character varying(64),
    quantite numeric,
    date date,
    motif text,
    CONSTRAINT retour_produit_quantite_check CHECK ((quantite >= (0)::numeric))
);


ALTER TABLE public.retour_produit OWNER TO postgres;

--
-- TOC entry 234 (class 1259 OID 43851)
-- Name: retour_produit_idretour_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.retour_produit_idretour_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.retour_produit_idretour_seq OWNER TO postgres;

--
-- TOC entry 3568 (class 0 OID 0)
-- Dependencies: 234
-- Name: retour_produit_idretour_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.retour_produit_idretour_seq OWNED BY public.retour_produit.idretour;


--
-- TOC entry 3276 (class 2604 OID 43873)
-- Name: achat idachat; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.achat ALTER COLUMN idachat SET DEFAULT nextval('public.achat_idachat_seq'::regclass);


--
-- TOC entry 3274 (class 2604 OID 43810)
-- Name: client idclient; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.client ALTER COLUMN idclient SET DEFAULT nextval('public.client_idclient_seq'::regclass);


--
-- TOC entry 3269 (class 2604 OID 43740)
-- Name: commande idcommande; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.commande ALTER COLUMN idcommande SET DEFAULT nextval('public.commande_idcommande_seq'::regclass);


--
-- TOC entry 3280 (class 2604 OID 43941)
-- Name: compte_structure idcompte; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.compte_structure ALTER COLUMN idcompte SET DEFAULT nextval('public.compte_structure_idcompte_seq'::regclass);


--
-- TOC entry 3263 (class 2604 OID 43627)
-- Name: conditionnement idcondi; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.conditionnement ALTER COLUMN idcondi SET DEFAULT nextval('public.conditionnement_idcondi_seq'::regclass);


--
-- TOC entry 3268 (class 2604 OID 43731)
-- Name: fournisseur idfournisseur; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fournisseur ALTER COLUMN idfournisseur SET DEFAULT nextval('public.fournisseur_idfournisseur_seq'::regclass);


--
-- TOC entry 3264 (class 2604 OID 43643)
-- Name: fractionnement id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fractionnement ALTER COLUMN id SET DEFAULT nextval('public.fractionnement_id_seq'::regclass);


--
-- TOC entry 3267 (class 2604 OID 43691)
-- Name: gestionnaire idgestionnaire; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.gestionnaire ALTER COLUMN idgestionnaire SET DEFAULT nextval('public.gestionnaire_idgestionnaire_seq'::regclass);


--
-- TOC entry 3270 (class 2604 OID 43761)
-- Name: livre idlivre; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.livre ALTER COLUMN idlivre SET DEFAULT nextval('public.livre_idlivre_seq'::regclass);


--
-- TOC entry 3271 (class 2604 OID 43786)
-- Name: mouvementstock idmouvement; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.mouvementstock ALTER COLUMN idmouvement SET DEFAULT nextval('public.mouvementstock_idmouvement_seq'::regclass);


--
-- TOC entry 3285 (class 2604 OID 43954)
-- Name: operation_compte idoperation; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.operation_compte ALTER COLUMN idoperation SET DEFAULT nextval('public.operation_compte_idoperation_seq'::regclass);


--
-- TOC entry 3278 (class 2604 OID 43911)
-- Name: paiement_client idpaiement_client; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.paiement_client ALTER COLUMN idpaiement_client SET DEFAULT nextval('public.paiement_client_idpaiement_client_seq'::regclass);


--
-- TOC entry 3279 (class 2604 OID 43926)
-- Name: paiement_fournisseur idpaiement_fournisseur; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.paiement_fournisseur ALTER COLUMN idpaiement_fournisseur SET DEFAULT nextval('public.paiement_fournisseur_idpaiement_fournisseur_seq'::regclass);


--
-- TOC entry 3261 (class 2604 OID 43612)
-- Name: produit id_produit; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produit ALTER COLUMN id_produit SET DEFAULT nextval('public.produit_id_produit_seq'::regclass);


--
-- TOC entry 3265 (class 2604 OID 43663)
-- Name: produit_fils id_produit; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produit_fils ALTER COLUMN id_produit SET DEFAULT nextval('public.produit_fils_id_produit_seq'::regclass);


--
-- TOC entry 3275 (class 2604 OID 43855)
-- Name: retour_produit idretour; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.retour_produit ALTER COLUMN idretour SET DEFAULT nextval('public.retour_produit_idretour_seq'::regclass);


--
-- TOC entry 3538 (class 0 OID 43870)
-- Dependencies: 237
-- Data for Name: achat; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.achat (idachat, idclient, idgestionnaire, date, quantite, pu, statut, type_paiement) FROM stdin;
1	1	1	2025-06-15	10	55	validé	total
2	1	1	2025-06-15	20	55	validé	total
\.


--
-- TOC entry 3534 (class 0 OID 43807)
-- Dependencies: 233
-- Data for Name: client; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.client (idclient, nom, prenom, email, telephone, adresse) FROM stdin;
1	Dupont	Jean	jean.dupont@example.com	0123456789	123 Rue de Paris, 75001 Paris
\.


--
-- TOC entry 3528 (class 0 OID 43737)
-- Dependencies: 227
-- Data for Name: commande; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.commande (idcommande, idgestionnaire, id_produit, qte, pu, date, statut) FROM stdin;
2	1	1	100	50	2025-06-15	livrée
3	1	3	60	7000	2025-06-15	livrée
\.


--
-- TOC entry 3545 (class 0 OID 43938)
-- Dependencies: 244
-- Data for Name: compte_structure; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.compte_structure (idcompte, solde, devise, date_creation, statut) FROM stdin;
1	1000000	XAF	2025-06-15	actif
\.


--
-- TOC entry 3539 (class 0 OID 43891)
-- Dependencies: 238
-- Data for Name: concernne; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.concernne (idachat, id_produit) FROM stdin;
1	1
2	1
\.


--
-- TOC entry 3518 (class 0 OID 43624)
-- Dependencies: 217
-- Data for Name: conditionnement; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.conditionnement (idcondi, id_produit, nom_conditionnement, capacite, unite, prix_unitaire) FROM stdin;
1	1	Boîte de 50g	50	g	5.00
2	2	Bouteille de 1L	1000	ml	3.50
6	3	carton	60	pièce	300
\.


--
-- TOC entry 3526 (class 0 OID 43728)
-- Dependencies: 225
-- Data for Name: fournisseur; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.fournisseur (idfournisseur, nom, prenom, email, telephone, adresse) FROM stdin;
1	Dupont	Jean	jean.dupont@example.com	0123456789	123 Rue de Paris, 75001 Paris
\.


--
-- TOC entry 3520 (class 0 OID 43640)
-- Dependencies: 219
-- Data for Name: fractionnement; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.fractionnement (id, id_produit_parent, idcondi, quantite_parent) FROM stdin;
1	1	1	10
2	2	2	15
12	3	6	20
\.


--
-- TOC entry 3524 (class 0 OID 43688)
-- Dependencies: 223
-- Data for Name: gestionnaire; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.gestionnaire (idgestionnaire, nom, prenom, email, telephone, password, adresse, role) FROM stdin;
1	Leroy	Alice	alice.leroy@example.com	0147253689	securepassword1	789 Boulevard Saint-Michel, 75005 Paris	Administrateur
\.


--
-- TOC entry 3530 (class 0 OID 43758)
-- Dependencies: 229
-- Data for Name: livre; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.livre (idlivre, idfournisseur, id_produit, date_reception, statut, type_livraison, quantite_livree, type_appro, idcommande) FROM stdin;
4	1	1	2025-06-15	partielle	livraison partielle	40	avec paiement	2
5	1	1	2025-06-15	livrée	livraison totale	60	avec paiement	2
7	1	3	2025-06-15	En attente	Standard	10	avec paiement	3
8	1	3	2025-06-15	En attente	Standard	50	avec paiement	3
9	1	\N	2025-06-15	validée	total	60	avec paiement	3
\.


--
-- TOC entry 3532 (class 0 OID 43783)
-- Dependencies: 231
-- Data for Name: mouvementstock; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.mouvementstock (idmouvement, id_produit, entre, sortie, quantite, pu, montant_entree, montant_sortie, date, intitule) FROM stdin;
1	1	40	0	40	50	2000	0	2025-06-15	Livraison commande #2
2	1	60	0	60	50	3000	0	2025-06-15	Livraison commande #2
3	1	0	10	10	0	0	500	2025-06-15	Vente produit #1
4	1	0	10	10	55	0	550	2025-06-15	Vente produit #1
5	1	0	20	140	55	0	1100	2025-06-15	Vente produit #2
6	3	10	0	10	7000	70000	0	2025-06-15	Livraison commande #3
7	3	50	0	60	7000	350000	0	2025-06-15	Livraison commande #3
8	3	60	0	130	7000	420000	0	2025-06-15	Livraison commande #3
\.


--
-- TOC entry 3547 (class 0 OID 43951)
-- Dependencies: 246
-- Data for Name: operation_compte; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.operation_compte (idoperation, idcompte, type_operation, sens, montant, date_operation, description, idpaiement_fournisseur, idpaiement_client) FROM stdin;
1	\N	vente	entree	500	2025-06-15 01:17:46.965424	Paiement pour achat ID 1	\N	\N
2	\N	vente	entree	2150	2025-06-15 01:25:49.66164	Paiement pour achat ID 1	\N	\N
3	\N	achat	sortie	5000	2025-06-15 01:29:29.965782	Paiement pour commande ID 2	\N	\N
\.


--
-- TOC entry 3541 (class 0 OID 43908)
-- Dependencies: 240
-- Data for Name: paiement_client; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.paiement_client (idpaiement_client, idachat, montant, date, statut, type_paiement) FROM stdin;
1	1	500	2025-06-15	validé	total
2	1	2150	2025-06-15	validé	total
\.


--
-- TOC entry 3543 (class 0 OID 43923)
-- Dependencies: 242
-- Data for Name: paiement_fournisseur; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.paiement_fournisseur (idpaiement_fournisseur, idcommande, montant, date, statut, type_paiement) FROM stdin;
2	2	5000	2025-06-15	validé	total
\.


--
-- TOC entry 3516 (class 0 OID 43609)
-- Dependencies: 215
-- Data for Name: produit; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.produit (id_produit, ref, nom, prix_unitaire, quantite_initiale, quantite_finale, seuil_alerte, capacite, date, unite) FROM stdin;
2	P002	Produit B	15.00	200	185	20	100	2025-06-15	litre
1	P001	Produit A	10.50	100	150	10	50	2025-06-15	kg
3	R392	savon	10500	100	\N	20	60	2025-06-15	kg
\.


--
-- TOC entry 3522 (class 0 OID 43660)
-- Dependencies: 221
-- Data for Name: produit_fils; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.produit_fils (id_produit, ref, nom, prix_unitaire, quantite_initiale, quantite_finale, seuil_alerte, capacite, date, unite) FROM stdin;
11	R392_F11	savon - Boîte de 50g	5.00	1200	1200	20	50	2025-06-15	g
12	R392_F12	savon - carton	300	1200	1200	20	60	2025-06-15	pièce
\.


--
-- TOC entry 3536 (class 0 OID 43852)
-- Dependencies: 235
-- Data for Name: retour_produit; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.retour_produit (idretour, id_produit, source, quantite, date, motif) FROM stdin;
\.


--
-- TOC entry 3569 (class 0 OID 0)
-- Dependencies: 236
-- Name: achat_idachat_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.achat_idachat_seq', 2, true);


--
-- TOC entry 3570 (class 0 OID 0)
-- Dependencies: 232
-- Name: client_idclient_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.client_idclient_seq', 1, true);


--
-- TOC entry 3571 (class 0 OID 0)
-- Dependencies: 226
-- Name: commande_idcommande_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.commande_idcommande_seq', 3, true);


--
-- TOC entry 3572 (class 0 OID 0)
-- Dependencies: 243
-- Name: compte_structure_idcompte_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.compte_structure_idcompte_seq', 1, true);


--
-- TOC entry 3573 (class 0 OID 0)
-- Dependencies: 216
-- Name: conditionnement_idcondi_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.conditionnement_idcondi_seq', 6, true);


--
-- TOC entry 3574 (class 0 OID 0)
-- Dependencies: 224
-- Name: fournisseur_idfournisseur_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.fournisseur_idfournisseur_seq', 1, true);


--
-- TOC entry 3575 (class 0 OID 0)
-- Dependencies: 218
-- Name: fractionnement_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.fractionnement_id_seq', 12, true);


--
-- TOC entry 3576 (class 0 OID 0)
-- Dependencies: 222
-- Name: gestionnaire_idgestionnaire_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.gestionnaire_idgestionnaire_seq', 1, true);


--
-- TOC entry 3577 (class 0 OID 0)
-- Dependencies: 228
-- Name: livre_idlivre_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.livre_idlivre_seq', 9, true);


--
-- TOC entry 3578 (class 0 OID 0)
-- Dependencies: 230
-- Name: mouvementstock_idmouvement_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.mouvementstock_idmouvement_seq', 8, true);


--
-- TOC entry 3579 (class 0 OID 0)
-- Dependencies: 245
-- Name: operation_compte_idoperation_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.operation_compte_idoperation_seq', 3, true);


--
-- TOC entry 3580 (class 0 OID 0)
-- Dependencies: 239
-- Name: paiement_client_idpaiement_client_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.paiement_client_idpaiement_client_seq', 2, true);


--
-- TOC entry 3581 (class 0 OID 0)
-- Dependencies: 241
-- Name: paiement_fournisseur_idpaiement_fournisseur_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.paiement_fournisseur_idpaiement_fournisseur_seq', 2, true);


--
-- TOC entry 3582 (class 0 OID 0)
-- Dependencies: 220
-- Name: produit_fils_id_produit_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.produit_fils_id_produit_seq', 12, true);


--
-- TOC entry 3583 (class 0 OID 0)
-- Dependencies: 214
-- Name: produit_id_produit_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.produit_id_produit_seq', 3, true);


--
-- TOC entry 3584 (class 0 OID 0)
-- Dependencies: 234
-- Name: retour_produit_idretour_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.retour_produit_idretour_seq', 1, false);


--
-- TOC entry 3339 (class 2606 OID 43880)
-- Name: achat achat_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.achat
    ADD CONSTRAINT achat_pkey PRIMARY KEY (idachat);


--
-- TOC entry 3335 (class 2606 OID 43814)
-- Name: client client_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.client
    ADD CONSTRAINT client_pkey PRIMARY KEY (idclient);


--
-- TOC entry 3329 (class 2606 OID 43746)
-- Name: commande commande_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.commande
    ADD CONSTRAINT commande_pkey PRIMARY KEY (idcommande);


--
-- TOC entry 3347 (class 2606 OID 43949)
-- Name: compte_structure compte_structure_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.compte_structure
    ADD CONSTRAINT compte_structure_pkey PRIMARY KEY (idcompte);


--
-- TOC entry 3341 (class 2606 OID 43895)
-- Name: concernne concernne_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.concernne
    ADD CONSTRAINT concernne_pkey PRIMARY KEY (idachat, id_produit);


--
-- TOC entry 3319 (class 2606 OID 43633)
-- Name: conditionnement conditionnement_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.conditionnement
    ADD CONSTRAINT conditionnement_pkey PRIMARY KEY (idcondi);


--
-- TOC entry 3327 (class 2606 OID 43735)
-- Name: fournisseur fournisseur_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fournisseur
    ADD CONSTRAINT fournisseur_pkey PRIMARY KEY (idfournisseur);


--
-- TOC entry 3321 (class 2606 OID 43648)
-- Name: fractionnement fractionnement_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fractionnement
    ADD CONSTRAINT fractionnement_pkey PRIMARY KEY (id);


--
-- TOC entry 3325 (class 2606 OID 43695)
-- Name: gestionnaire gestionnaire_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.gestionnaire
    ADD CONSTRAINT gestionnaire_pkey PRIMARY KEY (idgestionnaire);


--
-- TOC entry 3331 (class 2606 OID 43766)
-- Name: livre livre_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.livre
    ADD CONSTRAINT livre_pkey PRIMARY KEY (idlivre);


--
-- TOC entry 3333 (class 2606 OID 43798)
-- Name: mouvementstock mouvementstock_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.mouvementstock
    ADD CONSTRAINT mouvementstock_pkey PRIMARY KEY (idmouvement);


--
-- TOC entry 3349 (class 2606 OID 43961)
-- Name: operation_compte operation_compte_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.operation_compte
    ADD CONSTRAINT operation_compte_pkey PRIMARY KEY (idoperation);


--
-- TOC entry 3343 (class 2606 OID 43916)
-- Name: paiement_client paiement_client_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.paiement_client
    ADD CONSTRAINT paiement_client_pkey PRIMARY KEY (idpaiement_client);


--
-- TOC entry 3345 (class 2606 OID 43931)
-- Name: paiement_fournisseur paiement_fournisseur_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.paiement_fournisseur
    ADD CONSTRAINT paiement_fournisseur_pkey PRIMARY KEY (idpaiement_fournisseur);


--
-- TOC entry 3323 (class 2606 OID 43673)
-- Name: produit_fils produit_fils_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produit_fils
    ADD CONSTRAINT produit_fils_pkey PRIMARY KEY (id_produit);


--
-- TOC entry 3317 (class 2606 OID 43622)
-- Name: produit produit_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produit
    ADD CONSTRAINT produit_pkey PRIMARY KEY (id_produit);


--
-- TOC entry 3337 (class 2606 OID 43860)
-- Name: retour_produit retour_produit_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.retour_produit
    ADD CONSTRAINT retour_produit_pkey PRIMARY KEY (idretour);


--
-- TOC entry 3372 (class 2620 OID 43906)
-- Name: concernne trg_achat_maj_stock_trigger; Type: TRIGGER; Schema: public; Owner: postgres
--

CREATE TRIGGER trg_achat_maj_stock_trigger AFTER INSERT ON public.concernne FOR EACH ROW EXECUTE FUNCTION public.trg_achat_maj_stock();


--
-- TOC entry 3370 (class 2620 OID 43987)
-- Name: produit_fils trg_delete_produit_fils; Type: TRIGGER; Schema: public; Owner: postgres
--

CREATE TRIGGER trg_delete_produit_fils AFTER DELETE ON public.produit_fils FOR EACH ROW EXECUTE FUNCTION public.trg_after_delete_produit_fils();


--
-- TOC entry 3369 (class 2620 OID 43985)
-- Name: fractionnement trg_fractionnement; Type: TRIGGER; Schema: public; Owner: postgres
--

CREATE TRIGGER trg_fractionnement AFTER INSERT ON public.fractionnement FOR EACH ROW EXECUTE FUNCTION public.trg_after_fractionnement();


--
-- TOC entry 3371 (class 2620 OID 43805)
-- Name: livre trg_livre_maj_stock_et_commande_trigger; Type: TRIGGER; Schema: public; Owner: postgres
--

CREATE TRIGGER trg_livre_maj_stock_et_commande_trigger AFTER INSERT ON public.livre FOR EACH ROW EXECUTE FUNCTION public.trg_livre_maj_stock_et_commande();


--
-- TOC entry 3360 (class 2606 OID 43881)
-- Name: achat achat_idclient_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.achat
    ADD CONSTRAINT achat_idclient_fkey FOREIGN KEY (idclient) REFERENCES public.client(idclient) ON DELETE SET NULL;


--
-- TOC entry 3361 (class 2606 OID 43886)
-- Name: achat achat_idgestionnaire_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.achat
    ADD CONSTRAINT achat_idgestionnaire_fkey FOREIGN KEY (idgestionnaire) REFERENCES public.gestionnaire(idgestionnaire) ON DELETE SET NULL;


--
-- TOC entry 3353 (class 2606 OID 43752)
-- Name: commande commande_id_produit_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.commande
    ADD CONSTRAINT commande_id_produit_fkey FOREIGN KEY (id_produit) REFERENCES public.produit(id_produit) ON DELETE CASCADE;


--
-- TOC entry 3354 (class 2606 OID 43747)
-- Name: commande commande_idgestionnaire_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.commande
    ADD CONSTRAINT commande_idgestionnaire_fkey FOREIGN KEY (idgestionnaire) REFERENCES public.gestionnaire(idgestionnaire) ON DELETE SET NULL;


--
-- TOC entry 3362 (class 2606 OID 43901)
-- Name: concernne concernne_id_produit_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.concernne
    ADD CONSTRAINT concernne_id_produit_fkey FOREIGN KEY (id_produit) REFERENCES public.produit(id_produit) ON DELETE CASCADE;


--
-- TOC entry 3363 (class 2606 OID 43896)
-- Name: concernne concernne_idachat_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.concernne
    ADD CONSTRAINT concernne_idachat_fkey FOREIGN KEY (idachat) REFERENCES public.achat(idachat) ON DELETE CASCADE;


--
-- TOC entry 3350 (class 2606 OID 43634)
-- Name: conditionnement conditionnement_id_produit_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.conditionnement
    ADD CONSTRAINT conditionnement_id_produit_fkey FOREIGN KEY (id_produit) REFERENCES public.produit(id_produit) ON DELETE CASCADE;


--
-- TOC entry 3351 (class 2606 OID 43649)
-- Name: fractionnement fractionnement_id_produit_parent_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fractionnement
    ADD CONSTRAINT fractionnement_id_produit_parent_fkey FOREIGN KEY (id_produit_parent) REFERENCES public.produit(id_produit) ON DELETE CASCADE;


--
-- TOC entry 3352 (class 2606 OID 43654)
-- Name: fractionnement fractionnement_idcondi_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fractionnement
    ADD CONSTRAINT fractionnement_idcondi_fkey FOREIGN KEY (idcondi) REFERENCES public.conditionnement(idcondi) ON DELETE CASCADE;


--
-- TOC entry 3355 (class 2606 OID 43772)
-- Name: livre livre_id_produit_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.livre
    ADD CONSTRAINT livre_id_produit_fkey FOREIGN KEY (id_produit) REFERENCES public.produit(id_produit) ON DELETE CASCADE;


--
-- TOC entry 3356 (class 2606 OID 43777)
-- Name: livre livre_idcommande_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.livre
    ADD CONSTRAINT livre_idcommande_fkey FOREIGN KEY (idcommande) REFERENCES public.commande(idcommande) ON DELETE CASCADE;


--
-- TOC entry 3357 (class 2606 OID 43767)
-- Name: livre livre_idfournisseur_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.livre
    ADD CONSTRAINT livre_idfournisseur_fkey FOREIGN KEY (idfournisseur) REFERENCES public.fournisseur(idfournisseur) ON DELETE SET NULL;


--
-- TOC entry 3358 (class 2606 OID 43799)
-- Name: mouvementstock mouvementstock_id_produit_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.mouvementstock
    ADD CONSTRAINT mouvementstock_id_produit_fkey FOREIGN KEY (id_produit) REFERENCES public.produit(id_produit) ON DELETE CASCADE;


--
-- TOC entry 3366 (class 2606 OID 43962)
-- Name: operation_compte operation_compte_idcompte_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.operation_compte
    ADD CONSTRAINT operation_compte_idcompte_fkey FOREIGN KEY (idcompte) REFERENCES public.compte_structure(idcompte) ON DELETE CASCADE;


--
-- TOC entry 3367 (class 2606 OID 43972)
-- Name: operation_compte operation_compte_idpaiement_client_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.operation_compte
    ADD CONSTRAINT operation_compte_idpaiement_client_fkey FOREIGN KEY (idpaiement_client) REFERENCES public.paiement_client(idpaiement_client) ON DELETE CASCADE;


--
-- TOC entry 3368 (class 2606 OID 43967)
-- Name: operation_compte operation_compte_idpaiement_fournisseur_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.operation_compte
    ADD CONSTRAINT operation_compte_idpaiement_fournisseur_fkey FOREIGN KEY (idpaiement_fournisseur) REFERENCES public.paiement_fournisseur(idpaiement_fournisseur) ON DELETE CASCADE;


--
-- TOC entry 3364 (class 2606 OID 43917)
-- Name: paiement_client paiement_client_idachat_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.paiement_client
    ADD CONSTRAINT paiement_client_idachat_fkey FOREIGN KEY (idachat) REFERENCES public.achat(idachat) ON DELETE CASCADE;


--
-- TOC entry 3365 (class 2606 OID 43932)
-- Name: paiement_fournisseur paiement_fournisseur_idcommande_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.paiement_fournisseur
    ADD CONSTRAINT paiement_fournisseur_idcommande_fkey FOREIGN KEY (idcommande) REFERENCES public.commande(idcommande) ON DELETE CASCADE;


--
-- TOC entry 3359 (class 2606 OID 43861)
-- Name: retour_produit retour_produit_id_produit_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.retour_produit
    ADD CONSTRAINT retour_produit_id_produit_fkey FOREIGN KEY (id_produit) REFERENCES public.produit(id_produit) ON DELETE CASCADE;


-- Completed on 2025-06-15 05:30:21

--
-- PostgreSQL database dump complete
--

