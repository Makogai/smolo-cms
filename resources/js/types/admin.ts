export type StatusKod = 'otvoren' | 'dopuna' | 'odobren' | 'odbijen' | 'pasivan';
export type TipRjesenja = 'odobreno' | 'odbijeno';
export type TipIsplate = 'redovna' | 'razlika' | 'dodatna';
export type NacinIsplate = 'posta' | 'banka';
export type StatusKorisnika = 'aktivan' | 'pasivan';
export type TipDokumenta = 'licna_karta' | 'uvjerenje' | 'izjava' | 'rjesenje';

export interface Korisnik {
    id: number;
    ime: string;
    prezime: string;
    jmbg: string;
    adresa?: string | null;
    opstina?: string | null;
    status_korisnika: StatusKorisnika;
    iznos_naknade?: string | null;
    created_at?: string;
    updated_at?: string;
    predmeti_count?: number;
    predmeti?: Predmet[];
    isplate?: Isplata[];
    dokumenti?: Dokument[];
}

export interface StatusPredmeta {
    id: number;
    kod: StatusKod;
    naziv: string;
    boja: string;
    redoslijed?: number;
}

export interface Predmet {
    id: number;
    korisnik_id: number;
    status_predmeta_id: number;
    datum_podnosenja: string;
    napomena?: string | null;
    created_at?: string;
    korisnik?: Korisnik;
    status?: StatusPredmeta;
    dokumenti?: Dokument[];
    rjesenje?: Rjesenje | null;
    isplate?: Isplata[];
}

export interface Dokument {
    id: number;
    predmet_id?: number | null;
    korisnik_id?: number | null;
    tip_dokumenta: TipDokumenta;
    naziv_fajla: string;
    putanja: string;
    mime_type?: string | null;
    velicina?: number | null;
    datum_uploada: string;
    url?: string | null;
}

export interface Rjesenje {
    id: number;
    predmet_id: number;
    broj_rjesenja: string;
    tip: TipRjesenja;
    datum_donosenja: string;
    datum_vazenja?: string | null;
    obrazlozenje: string;
    dokument_id?: number | null;
    dokument?: Dokument | null;
    predmet?: Predmet;
}

export interface Isplata {
    id: number;
    korisnik_id: number;
    predmet_id?: number | null;
    datum_isplate: string;
    iznos: string;
    tip_isplate: TipIsplate;
    broj_spiska?: string | null;
    nacin_isplate: NacinIsplate;
    korisnik?: Korisnik;
}

export interface OdlukaNaknade {
    id: number;
    broj_odluke: string;
    datum_odluke: string;
    iznos: string;
    vazi_od: string;
    opis?: string | null;
    created_at?: string;
}

export interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

export interface Paginator<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
    links: PaginationLink[];
    path: string;
    first_page_url: string | null;
    last_page_url: string | null;
    next_page_url: string | null;
    prev_page_url: string | null;
}
