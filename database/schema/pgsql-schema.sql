--
-- PostgreSQL database dump
--

\restrict 9Dcux9aqgbhsCZpfolG4qM98OJLH6IO6tMRhuaFZTe5szCEeG53zBadfN7MFoFm

-- Dumped from database version 18.6
-- Dumped by pg_dump version 18.6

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
-- Name: public; Type: SCHEMA; Schema: -; Owner: -
--

-- *not* creating schema, since initdb creates it


--
-- Name: supplier_type; Type: TYPE; Schema: public; Owner: -
--

CREATE TYPE public.supplier_type AS ENUM (
    'Bahan Baku',
    'Bahan Penolong',
    'Bahan Baku dan Bahan Penolong'
);


--
-- Name: depresiasi_aset(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.depresiasi_aset(date) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	record_inventaris record;
	record_depresiasi record;
	nom_dep numeric;
	tgl date;
	n_d integer;
	total_depresiasi numeric;
	no_dep text;
	i integer;
	tingkat_susut numeric;
	nilai_buku numeric;
	ang_tahun integer;
	jum_tahun integer;
	j integer;
	thn integer;
	umr integer;
begin
	select (date_trunc('month',$1)+interval '1 month - 1 day')::date into tgl; 
	if $1 != tgl THEN 
		return 'Tanggal Bukan Akhir Bulan';
	else 
		i = 0;
		for record_inventaris in 
			select a.*, c.tingkat_penyusutan, d.metode_penyusutan ,coalesce(b.total_pengeluaran, 0) as total_pengeluaran, a.kuantitas - coalesce(b.total_pengeluaran, 0) as saldo_inventaris, d.umur_ekonomis from inventaris a  
			left join (select id_inventaris, sum(kuantitas_pengeluaran) as total_pengeluaran from pengeluaran_aset group by id_inventaris) b on a.id_inventaris = b.id_inventaris
			left join aset c on a.id_aset = c.id_aset 
			left join kategori_aset d on c.id_kategori_aset = d.id_kategori_aset
		loop 
			if record_inventaris.saldo_inventaris > 0 THEN
				total_depresiasi = 0;
				nilai_buku = 0;
				for record_depresiasi in 
					select * from depresiasi_aset d where d.id_inventaris = record_inventaris.id_inventaris
				loop
					total_depresiasi = total_depresiasi + record_depresiasi.nominal_depresiasi;
				end loop;
				nilai_buku = record_inventaris.harga_perolehan - total_depresiasi;
				if record_inventaris.metode_penyusutan = 'garislurus' then
					nom_dep = (record_inventaris.harga_perolehan - record_inventaris.nilai_residu) / record_inventaris.umur_ekonomis;
					if record_inventaris.harga_perolehan::numeric(30,4) - total_depresiasi::numeric(30,4) - nom_dep::numeric(30,4) >= record_inventaris.nilai_residu::numeric(30,4) THEN
						if date_trunc('MONTH',$1)::date = date_trunc('MONTH',record_inventaris.tgl_perolehan_inventaris)::date THEN
							if EXTRACT(DAY FROM record_inventaris.tgl_perolehan_inventaris) <= 15 THEN
								select 'DPR.'||substring(upper(md5(random()::text)),0,10) into no_dep;
								insert into depresiasi_aset(no_depresiasi_aset, tgl_depresiasi_aset, id_inventaris, nominal_depresiasi, user_id_created, user_id_updated, created_at, updated_at, kuantitas)
								VALUES (no_dep, $1, record_inventaris.id_inventaris, nom_dep, record_inventaris.user_id_created, record_inventaris.user_id_updated, now(), now(), 1);
								i = i+1;
							end if;
						elsif $1 > record_inventaris.tgl_perolehan_inventaris THEN
							select 'DPR.'||substring(upper(md5(random()::text)),0,10) into no_dep;
							insert into depresiasi_aset(no_depresiasi_aset, tgl_depresiasi_aset, id_inventaris, nominal_depresiasi, user_id_created, user_id_updated, created_at, updated_at, kuantitas)
							VALUES (no_dep, $1, record_inventaris.id_inventaris, nom_dep, record_inventaris.user_id_created, record_inventaris.user_id_updated, now(), now(), 1);
							i = i+1;
						end if;
					end if;
				elsif record_inventaris.metode_penyusutan = 'saldomenurun' then
					tingkat_susut = record_inventaris.tingkat_penyusutan / 12;
					nom_dep = (tingkat_susut/100::numeric) * nilai_buku;
					if record_inventaris.harga_perolehan - total_depresiasi - nom_dep >= 0 THEN
						if date_trunc('MONTH',$1)::date = date_trunc('MONTH',record_inventaris.tgl_perolehan_inventaris)::date THEN
							if EXTRACT(DAY FROM record_inventaris.tgl_perolehan_inventaris) <= 15 THEN
								select 'DPR.'||substring(upper(md5(random()::text)),0,10) into no_dep;
								insert into depresiasi_aset(no_depresiasi_aset, tgl_depresiasi_aset, id_inventaris, nominal_depresiasi, user_id_created, user_id_updated, created_at, updated_at, kuantitas)
								VALUES (no_dep, $1, record_inventaris.id_inventaris, nom_dep, record_inventaris.user_id_created, record_inventaris.user_id_updated, now(), now(), 1);
								i = i+1;
							end if;
						elsif $1 > record_inventaris.tgl_perolehan_inventaris THEN
							select 'DPR.'||substring(upper(md5(random()::text)),0,10) into no_dep;
							insert into depresiasi_aset(no_depresiasi_aset, tgl_depresiasi_aset, id_inventaris, nominal_depresiasi, user_id_created, user_id_updated, created_at, updated_at, kuantitas)
							VALUES (no_dep, $1, record_inventaris.id_inventaris, nom_dep, record_inventaris.user_id_created, record_inventaris.user_id_updated, now(), now(), 1);
							i = i+1;
						end if;
					end if;
				elsif record_inventaris.metode_penyusutan = 'angkatahun' then
					jum_tahun = record_inventaris.umur_ekonomis / 12;
					ang_tahun = 0;
					for j in 1..jum_tahun loop
						ang_tahun = ang_tahun + j;
					end loop;
					SELECT (EXTRACT(YEAR FROM age($1, record_inventaris.tgl_perolehan_inventaris)) + 1) into thn;
					umr = jum_tahun + 1 - thn;
					nom_dep = ((umr * (record_inventaris.harga_perolehan-record_inventaris.nilai_residu)) / ang_tahun) / 12;
					if record_inventaris.harga_perolehan - total_depresiasi - nom_dep >= 0 THEN
						if date_trunc('MONTH',$1)::date = date_trunc('MONTH',record_inventaris.tgl_perolehan_inventaris)::date THEN
							if EXTRACT(DAY FROM record_inventaris.tgl_perolehan_inventaris) <= 15 THEN
								select 'DPR.'||substring(upper(md5(random()::text)),0,10) into no_dep;
								insert into depresiasi_aset(no_depresiasi_aset, tgl_depresiasi_aset, id_inventaris, nominal_depresiasi, user_id_created, user_id_updated, created_at, updated_at, kuantitas)
								VALUES (no_dep, $1, record_inventaris.id_inventaris, nom_dep, record_inventaris.user_id_created, record_inventaris.user_id_updated, now(), now(), 1);
								i = i+1;
							end if;
						elsif $1 > record_inventaris.tgl_perolehan_inventaris THEN
							select 'DPR.'||substring(upper(md5(random()::text)),0,10) into no_dep;
							insert into depresiasi_aset(no_depresiasi_aset, tgl_depresiasi_aset, id_inventaris, nominal_depresiasi, user_id_created, user_id_updated, created_at, updated_at, kuantitas)
							VALUES (no_dep, $1, record_inventaris.id_inventaris, nom_dep, record_inventaris.user_id_created, record_inventaris.user_id_updated, now(), now(), 1);
							i = i+1;
						end if;
					end if;
				end if;
			end if;
		end loop;
		if i = 0 THEN
			return 'aset tidak ada yang di depresiasi';
		else 
			return 'aset berhasil di depresiasi sebanyak ' || i;
		end if;
	end if;
	EXCEPTION
	WHEN unique_violation THEN
		return 'Data gagal masuk, terjadi duplikasi depresiasi silakan coba lagi';
end;
$_$;


--
-- Name: depresiasi_aset(date, bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.depresiasi_aset(date, bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	record_inventaris record;
	record_depresiasi record;
	nom_dep numeric;
	tgl date;
	n_d integer;
	total_depresiasi numeric;
	no_dep text;
	i integer;
begin
	select (date_trunc('month',$1)+interval '1 month - 1 day')::date into tgl; 
	if $1 != tgl THEN 
		return 'Tanggal Bukan Akhir Bulan';
	else 
		i = 0;
		for record_inventaris in 
			select a.*, coalesce(b.total_pengeluaran, 0) as total_pengeluaran, a.kuantitas - coalesce(b.total_pengeluaran, 0) as saldo_inventaris, d.umur_ekonomis from inventaris a  
			left join (select id_inventaris, sum(kuantitas_pengeluaran) as total_pengeluaran from pengeluaran_aset group by id_inventaris) b on a.id_inventaris = b.id_inventaris
			left join aset c on a.id_aset = c.id_aset 
			left join kategori_aset d on c.id_kategori_aset = d.id_kategori_aset
			where a.id_inventaris = $2 
		loop 
			if record_inventaris.saldo_inventaris > 0 THEN
				total_depresiasi = 0;
				for record_depresiasi in 
					select * from depresiasi_aset d where d.id_inventaris = $2
				loop
					total_depresiasi = total_depresiasi + record_depresiasi.nominal_depresiasi;
				end loop;
				nom_dep = (record_inventaris.harga_perolehan - record_inventaris.nilai_residu) / record_inventaris.umur_ekonomis;
				if record_inventaris.harga_perolehan - total_depresiasi - nom_dep >= record_inventaris.nilai_residu THEN
					if date_trunc('MONTH',$1)::date = date_trunc('MONTH',record_inventaris.tgl_perolehan_inventaris)::date THEN
						if EXTRACT(DAY FROM record_inventaris.tgl_perolehan_inventaris) <= 15 THEN
							select 'DPR.'||substring(upper(md5(random()::text)),0,10) into no_dep;
							insert into depresiasi_aset(no_depresiasi_aset, tgl_depresiasi_aset, id_inventaris, nominal_depresiasi, user_id_created, user_id_updated, created_at, updated_at, kuantitas)
							VALUES (no_dep, $1, record_inventaris.id_inventaris, nom_dep, record_inventaris.user_id_created, record_inventaris.user_id_updated, now(), now(), 1);
							i = i+1;
						else
							return 'Tanggal Perolehan diatas tanggal 15';
						end if;
					elsif $1 > record_inventaris.tgl_perolehan_inventaris THEN
						select 'DPR.'||substring(upper(md5(random()::text)),0,10) into no_dep;
						insert into depresiasi_aset(no_depresiasi_aset, tgl_depresiasi_aset, id_inventaris, nominal_depresiasi, user_id_created, user_id_updated, created_at, updated_at, kuantitas)
						VALUES (no_dep, $1, record_inventaris.id_inventaris, nom_dep, record_inventaris.user_id_created, record_inventaris.user_id_updated, now(), now(), 1);
						i = i+1;
					else 
						return 'Tanggal Depresiasi tidak boleh kurang dari tanggal Perolehan';
					end if;
				end if;
			end if;
		end loop;
		if i = 0 THEN
			return 'aset tidak ada yang di depresiasi';
		else 
			return 'aset berhasil di depresiasi';
		end if;
	end if;
	EXCEPTION
	WHEN unique_violation THEN
		return 'Data gagal masuk, terjadi duplikasi depresiasi silakan coba lagi';
end;
$_$;


--
-- Name: jurnal_depresiasi_aset(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.jurnal_depresiasi_aset(date) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	record_depresiasi_aset record;
	i integer;
	id_jurnal bigint;
	no_jur character varying;
	
begin
	i=0;
	for record_depresiasi_aset in 
		select a.*, c.id_akun_beban_penyusutan, c.id_akun_akumulasi_penyusutan from depresiasi_aset a 
		left join inventaris b on a.id_inventaris = b.id_inventaris
		left join aset c on b.id_aset = c.id_aset
		where a.tgl_depresiasi_aset = $1
	loop 
		no_jur = 'J' || record_depresiasi_aset.no_depresiasi_aset;
		insert into jurnal_header(created_at,updated_at, user_id_created, user_id_updated,no_jurnal,tgl_jurnal,keterangan, id_transaksi, jenis_transaksi)
			VALUES (now(),now(), record_depresiasi_aset.user_id_created, 
			record_depresiasi_aset.user_id_created, no_jur,record_depresiasi_aset.tgl_depresiasi_aset, 
			'Jurnal depresiasi aset no ' || record_depresiasi_aset.no_depresiasi_aset, record_depresiasi_aset.id_depresiasi_aset, 'depresiasi aset')
			returning id_jurnal_header into id_jurnal;
			insert into jurnal_detail(created_at,updated_at, user_id_created, user_id_updated, id_jurnal_header,
				id_akun,debet,kredit)
			VALUES (now(),now(), record_depresiasi_aset.user_id_created, 
			record_depresiasi_aset.user_id_created, id_jurnal, record_depresiasi_aset.id_akun_beban_penyusutan,
				record_depresiasi_aset.nominal_depresiasi, 0);
			insert into jurnal_detail(created_at,updated_at, user_id_created, user_id_updated, id_jurnal_header,
				id_akun,debet,kredit)
			VALUES (now(),now(), record_depresiasi_aset.user_id_created, 
			record_depresiasi_aset.user_id_created, id_jurnal, record_depresiasi_aset.id_akun_akumulasi_penyusutan,
				0, record_depresiasi_aset.nominal_depresiasi);
	end loop;
	return 'berhasil sukses input data jurnal';
	EXCEPTION WHEN unique_violation THEN
		return 'Data gagal masuk ada duplikasi data';
	WHEN foreign_key_violation THEN
		return 'Ada yang salah dari beberapa referensi data yang dimasukkan, silakan coba lagi';
	WHEN not_null_violation THEN
		return 'Data gagal masuk, ada isian mandatory yang kosong';	
end;
$_$;


--
-- Name: jurnal_pelepasan_aset(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.jurnal_pelepasan_aset(bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	record_pelepasan_aset record;
	record_depresiasi_aset record;
	untung integer;
	rugi integer;
	i integer;
	id_jurnal bigint; 
	total_akumulasi numeric;
	nilai_akhir_aset numeric;
begin
	i=0;
	for record_pelepasan_aset in 
		select a.*, b.id_akun_kas, c.harga_perolehan ,d.id_akun_akumulasi_penyusutan, d.id_akun_aktiva_tetap from pelepasan_aset a 
		left join kas b on a.id_kas = b.id_kas 
		left join inventaris c on a.id_inventaris = c.id_inventaris
		left join aset d on c.id_aset = d.id_aset
		where a.id_pelepasan_aset = $1 loop 
			if record_pelepasan_aset.kategori_pelepasan = 'Pemusnahan' then 
				total_akumulasi = 0;
				for record_depresiasi_aset in select * from depresiasi_aset where 
					id_inventaris = record_pelepasan_aset.id_inventaris 
				loop
					total_akumulasi = total_akumulasi + record_depresiasi_aset.nominal_depresiasi;
				end loop;
				nilai_akhir_aset = record_pelepasan_aset.harga_perolehan - total_akumulasi;
				if nilai_akhir_aset = 0 then
					insert into jurnal_header (created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi)
					values (now(), record_pelepasan_aset.user_id_created,'J'||record_pelepasan_aset.no_pelepasan_aset, record_pelepasan_aset.tgl_pelepasan_aset, 'Pelepasan Aset', record_pelepasan_aset.id_pelepasan_aset,'pelepasan aset')
					returning id_jurnal_header into id_jurnal;

					insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
					values (now(),record_pelepasan_aset.user_id_created, id_jurnal, record_pelepasan_aset.id_akun_akumulasi_penyusutan, total_akumulasi, 0);
					insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
					values (now(),record_pelepasan_aset.user_id_created, id_jurnal, record_pelepasan_aset.id_akun_aktiva_tetap, 0,record_pelepasan_aset.harga_perolehan);
					return 'berhasil membuat jurnal';
				else
					select id_akun into rugi from akun_default where id_akun_default = 'kerugian pelepasan aset';
					if rugi isNUll then
						return 'Akun Kerugian Pelepasan Aset Belum di Set';
					else 
						insert into jurnal_header (created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi)
						values (now(), record_pelepasan_aset.user_id_created,'J'||record_pelepasan_aset.no_pelepasan_aset, record_pelepasan_aset.tgl_pelepasan_aset, 'Pelepasan Aset', record_pelepasan_aset.id_pelepasan_aset,'pelepasan aset')
						returning id_jurnal_header into id_jurnal;
	
						insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
						values (now(),record_pelepasan_aset.user_id_created, id_jurnal, record_pelepasan_aset.id_akun_akumulasi_penyusutan, total_akumulasi, 0);
						insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
						values (now(),record_pelepasan_aset.user_id_created, id_jurnal, rugi, nilai_akhir_aset, 0);

						insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
						values (now(),record_pelepasan_aset.user_id_created, id_jurnal, record_pelepasan_aset.id_akun_aktiva_tetap, 0,record_pelepasan_aset.harga_perolehan);
						return 'berhasil membuat jurnal';
					end if;
				end if;
			else
				--Penjualan
				total_akumulasi = 0;
				for record_depresiasi_aset in select * from depresiasi_aset where 
					id_inventaris = record_pelepasan_aset.id_inventaris 
				loop
					total_akumulasi = total_akumulasi + record_depresiasi_aset.nominal_depresiasi;
				end loop;
				nilai_akhir_aset = record_pelepasan_aset.harga_perolehan - total_akumulasi;
				select id_akun into untung from akun_default where id_akun_default = 'keuntungan pelepasan aset';
				select id_akun into rugi from akun_default where id_akun_default = 'kerugian pelepasan aset';

				if nilai_akhir_aset <= record_pelepasan_aset.nominal_pelepasan then
					if untung isNULL then
						return 'Akun Keuntungan Pelepasan Aset Belum di set';
					else 
						insert into jurnal_header (created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi)
						values (now(), record_pelepasan_aset.user_id_created,'J'||record_pelepasan_aset.no_pelepasan_aset, record_pelepasan_aset.tgl_pelepasan_aset, 'Pelepasan Aset', record_pelepasan_aset.id_pelepasan_aset,'pelepasan aset')
						returning id_jurnal_header into id_jurnal;
	
						insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
						values (now(),record_pelepasan_aset.user_id_created, id_jurnal, record_pelepasan_aset.id_akun_kas, record_pelepasan_aset.nominal_pelepasan, 0);
						insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
						values (now(),record_pelepasan_aset.user_id_created, id_jurnal, record_pelepasan_aset.id_akun_akumulasi_penyusutan, total_akumulasi, 0);
	
						insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
						values (now(),record_pelepasan_aset.user_id_created, id_jurnal, untung, 0, record_pelepasan_aset.nominal_pelepasan + total_akumulasi - record_pelepasan_aset.harga_perolehan);
						insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
						values (now(),record_pelepasan_aset.user_id_created, id_jurnal, record_pelepasan_aset.id_akun_aktiva_tetap, 0,record_pelepasan_aset.harga_perolehan);
						return 'berhasil membuat jurnal';
					end if;
					
				else
					if rugi isNULL then
						return 'Akun Kerugian Pelepasan Aset Belum di set';
					else 
						insert into jurnal_header (created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi)
						values (now(), record_pelepasan_aset.user_id_created,'J'||record_pelepasan_aset.no_pelepasan_aset, record_pelepasan_aset.tgl_pelepasan_aset, 'Pelepasan Aset', record_pelepasan_aset.id_pelepasan_aset,'pelepasan aset')
						returning id_jurnal_header into id_jurnal;

						insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
						values (now(),record_pelepasan_aset.user_id_created, id_jurnal, record_pelepasan_aset.id_akun_kas, record_pelepasan_aset.nominal_pelepasan, 0);
						insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
						values (now(),record_pelepasan_aset.user_id_created, id_jurnal, record_pelepasan_aset.id_akun_akumulasi_penyusutan, total_akumulasi, 0);
						insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
						values (now(),record_pelepasan_aset.user_id_created, id_jurnal, rugi, record_pelepasan_aset.harga_perolehan - record_pelepasan_aset.nominal_pelepasan - total_akumulasi, 0);

						insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
						values (now(),record_pelepasan_aset.user_id_created, id_jurnal, record_pelepasan_aset.id_akun_aktiva_tetap, 0,record_pelepasan_aset.harga_perolehan);
						return 'berhasil membuat jurnal';
					end if;
				end if;
			end if;
		i=i+1;
	end loop;
	if i=0 then 
		return 'Data tidak ditemukan';
	end if;
	EXCEPTION WHEN unique_violation THEN
		return 'Data gagal masuk ada duplikasi data';
	WHEN foreign_key_violation THEN
		return 'Ada yang salah dari beberapa referensi data yang dimasukkan, silakan coba lagi';
	WHEN not_null_violation THEN
		return 'Data gagal masuk, ada isian mandatory yang kosong';	
end;
$_$;


--
-- Name: jurnal_pelunasan_aset(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.jurnal_pelunasan_aset(bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	record_pelunasan_aset record;
	i integer;
	id_jurnal bigint; 
begin
	i=0;
	for record_pelunasan_aset in 
		select a.*, b.id_akun_kas, d.id_akun_hutang from pelunasan_aset a 
		left join kas b on a.id_kas = b.id_kas 
		left join perolehan_aset_header c on a.id_perolehan_aset = c.id_perolehan_aset_header
		left join vendor d on c.id_vendor = d.id_vendor
		where a.id_pelunasan_aset = $1 loop 

			insert into jurnal_header (created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi)
			values (now(), record_pelunasan_aset.user_id_created,'J'||record_pelunasan_aset.no_pelunasan_aset, record_pelunasan_aset.tgl_pelunasan_aset, 'Pelunasan Aset', record_pelunasan_aset.id_pelunasan_aset,'pelunasan aset')
			returning id_jurnal_header into id_jurnal;
			
			insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
			values (now(),record_pelunasan_aset.user_id_created, id_jurnal, record_pelunasan_aset.id_akun_hutang, record_pelunasan_aset.nominal_pelunasan, 0);
			insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
			values (now(),record_pelunasan_aset.user_id_created, id_jurnal, record_pelunasan_aset.id_akun_kas, 0,record_pelunasan_aset.nominal_pelunasan);
			return 'berhasil membuat jurnal';
		i=i+1;
	end loop;
	if i=0 then 
		return 'Data tidak ditemukan';
	end if;
	EXCEPTION WHEN unique_violation THEN
		return 'Data gagal masuk ada duplikasi data';
	WHEN foreign_key_violation THEN
		return 'Ada yang salah dari beberapa referensi data yang dimasukkan, silakan coba lagi';
	WHEN not_null_violation THEN
		return 'Data gagal masuk, ada isian mandatory yang kosong';	
end;
$_$;


--
-- Name: jurnal_pelunasan_kredit(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.jurnal_pelunasan_kredit(bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	record_pelunasan_kredit record;
	i integer;
	id_jurnal bigint; 
	
begin
	i=0;
	for record_pelunasan_kredit in 
		select a.*, b.id_akun_kas, e.id_akun_piutang from pelunasan_kredit a 
		left join kas b on a.id_kas = b.id_kas
		left join pengiriman_header c on a.id_pengiriman_header = c.id_pengiriman_header
		left join pemesanan_penjualan_header d on c.id_pemesanan_penjualan_header = d.id_pemesanan_penjualan_header
		left join pelanggan e on d.id_pelanggan = e.id_pelanggan
		where a.id_pelunasan_kredit = $1
	loop
		insert into jurnal_header (created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi)
		values (now(), record_pelunasan_kredit.user_id_created, 'J'|| record_pelunasan_kredit.no_pelunasan_kredit, record_pelunasan_kredit.tgl_pelunasan, record_pelunasan_kredit.keterangan, record_pelunasan_kredit.id_pelunasan_kredit, 'pelunasan kredit') returning id_jurnal_header into id_jurnal;
		insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet,kredit)
		values (now(), record_pelunasan_kredit.user_id_created, id_jurnal, record_pelunasan_kredit.id_akun_kas, record_pelunasan_kredit.nominal,0);
		insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet,kredit)
		values (now(), record_pelunasan_kredit.user_id_created, id_jurnal, record_pelunasan_kredit.id_akun_piutang,0, record_pelunasan_kredit.nominal);
		i=i+1;
		return 'Jurnal berhasil dibuat';
	end loop;
	if i=0 then
		return 'Data tidak ditemukan';
	end if;
	EXCEPTION WHEN unique_violation THEN
		return 'Data gagal masuk ada duplikasi data';
	WHEN foreign_key_violation THEN
		return 'Ada yang salah dari beberapa referensi data yang dimasukkan, silakan coba lagi';
	WHEN not_null_violation THEN
		return 'Data gagal masuk, ada isian mandatory yang kosong';	
end;
$_$;


--
-- Name: jurnal_pelunasan_pembelian(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.jurnal_pelunasan_pembelian(bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	record_pelunasan_pembelian record;
	i integer;
	id_jurnal bigint; 
	
begin
	i=0;
	for record_pelunasan_pembelian in 
		select a.*, b.id_akun_kas, e.id_akun_hutang from pelunasan_pembelian a 
		left join kas b on a.id_kas = b.id_kas
		left join penerimaan_header c on a.id_penerimaan_header = c.id_penerimaan_header
		left join pemesanan_header d on c.id_pemesanan_header = d.id_pemesanan_header
		left join supplier e on d.id_supplier = e.id_supplier
		where a.id_pelunasan = $1
	loop
		insert into jurnal_header (created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi)
		values (now(), record_pelunasan_pembelian.user_id_created, 'J'|| record_pelunasan_pembelian.no_pelunasan, record_pelunasan_pembelian.tgl_pelunasan, record_pelunasan_pembelian.keterangan, record_pelunasan_pembelian.id_pelunasan, 'pelunasan pembelian') returning id_jurnal_header into id_jurnal;
		insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet,kredit)
		values (now(), record_pelunasan_pembelian.user_id_created, id_jurnal, record_pelunasan_pembelian.id_akun_hutang, record_pelunasan_pembelian.nominal_pembayaran,0);
		insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet,kredit)
		values (now(), record_pelunasan_pembelian.user_id_created, id_jurnal, record_pelunasan_pembelian.id_akun_kas,0, record_pelunasan_pembelian.nominal_pembayaran);
		i=i+1;
		return 'Jurnal berhasil dibuat';
	end loop;
	if i=0 then
		return 'Data tidak ditemukan';
	end if;
	EXCEPTION WHEN unique_violation THEN
		return 'Data gagal masuk ada duplikasi data';
	WHEN foreign_key_violation THEN
		return 'Ada yang salah dari beberapa referensi data yang dimasukkan, silakan coba lagi';
	WHEN not_null_violation THEN
		return 'Data gagal masuk, ada isian mandatory yang kosong';	
end;
$_$;


--
-- Name: jurnal_pembayaran_upah(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.jurnal_pembayaran_upah(bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	record_pembayaran_upah record;
	i integer;
	id_jurnal bigint; 
	
begin
	i=0;
	for record_pembayaran_upah in 
		select * from pembayaran_upah a
		left join kas b on a.id_kas = b.id_kas
		left join produksi_detail_tenaga_kerja c on a.id_produksi_detail_tenaga_kerja = c.id_produksi_detail_tenaga_kerja
		left join pekerja d on c.id_pekerja = d.id_pekerja
		where a.id_pembayaran_upah = $1
	loop
		insert into jurnal_header (created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi)
		values (now(), record_pembayaran_upah.user_id_created, 'J'|| record_pembayaran_upah.no_pembayaran, record_pembayaran_upah.tgl_pembayaran, record_pembayaran_upah.keterangan, record_pembayaran_upah.id_pembayaran_upah, 'pembayaran upah') returning id_jurnal_header into id_jurnal;
		insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet,kredit)
		values (now(), record_pembayaran_upah.user_id_created, id_jurnal, record_pembayaran_upah.id_akun_utang_upah, record_pembayaran_upah.nominal,0);
		insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet,kredit)
		values (now(), record_pembayaran_upah.user_id_created, id_jurnal, record_pembayaran_upah.id_akun_kas,0, record_pembayaran_upah.nominal);
		i=i+1;
		return 'Jurnal berhasil dibuat';
	end loop;
	if i=0 then
		return 'Data tidak ditemukan';
	end if;
	EXCEPTION WHEN unique_violation THEN
		return 'Data gagal masuk ada duplikasi data';
	WHEN foreign_key_violation THEN
		return 'Ada yang salah dari beberapa referensi data yang dimasukkan, silakan coba lagi';
	WHEN not_null_violation THEN
		return 'Data gagal masuk, ada isian mandatory yang kosong';	
end;
$_$;


--
-- Name: jurnal_pembelian_tunai(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.jurnal_pembelian_tunai(bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	record_pembelian_tunai_header record;
	record_pembelian_tunai_detail record;
	i integer;
	id_jurnal bigint; 
	id_akun_ppn_masukan bigint;
	total_pembelian numeric;
	total_ppn numeric;
	
begin
	select id_akun into id_akun_ppn_masukan from akun_default where id_akun_default = 'ppn masukan';
	if id_akun_ppn_masukan ISNULL then
		return 'Akun PPN Masukan Belum Diisi';
	else
		i=0;
		for record_pembelian_tunai_header in select * from pembelian_tunai_header a
			left join kas b on a.id_kas = b.id_kas
			where id_pembelian_tunai_header = $1
		loop
			insert into jurnal_header (created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi)
			values (now (), record_pembelian_tunai_header.user_id_created, 'J' || record_pembelian_tunai_header.no_pembelian_tunai, record_pembelian_tunai_header.tanggal_pembelian_tunai, record_pembelian_tunai_header.keterangan, record_pembelian_tunai_header.id_pembelian_tunai_header, 'pembelian tunai') returning id_jurnal_header into id_jurnal;
			total_pembelian = 0;
			total_ppn = 0;
			for record_pembelian_tunai_detail in select * from pembelian_tunai_detail a 
				left join item b on a.id_item = b.id_item
				where id_pembelian_tunai_header = $1
			loop 
				insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
				values (now(), record_pembelian_tunai_detail.user_id_created, id_jurnal, record_pembelian_tunai_detail.id_akun_persediaan, record_pembelian_tunai_detail.kuantitas*(record_pembelian_tunai_detail.base_price), 0);
				total_pembelian = total_pembelian + record_pembelian_tunai_detail.kuantitas * (record_pembelian_tunai_detail.base_price);
				total_ppn = total_ppn + record_pembelian_tunai_detail.kuantitas * record_pembelian_tunai_detail.ppn;
			end loop;
			insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
			values (now(), record_pembelian_tunai_detail.user_id_created, id_jurnal, id_akun_ppn_masukan, total_ppn, 0);
			insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
			values (now(), record_pembelian_tunai_detail.user_id_created, id_jurnal, record_pembelian_tunai_header.id_akun_kas, 0 , total_pembelian + total_ppn);

			i=i+1;
			return 'Jurnal berhasil dibuat';
		end loop;


		if i=0 then
			return 'Data tidak ditemukan';
		end if;
	end if;
	
	EXCEPTION WHEN unique_violation THEN
		return 'Data gagal masuk ada duplikasi data';
	WHEN foreign_key_violation THEN
		return 'Ada yang salah dari beberapa referensi data yang dimasukkan, silakan coba lagi';
	WHEN not_null_violation THEN
		return 'Data gagal masuk, ada isian mandatory yang kosong';	
end;
$_$;


--
-- Name: jurnal_pemesanan(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.jurnal_pemesanan(bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	record_pemesanan_header record; 
	i integer;
	akun_kas bigint;
	nom_uang_muka numeric;
	id_jurnal bigint; 
	
begin
	i=0;
	for record_pemesanan_header in 
		select a.*, b.id_akun_kas, c.id_akun_uang_muka_pembelian from pemesanan_header a 
		left join kas b on a.id_kas = b.id_kas 
		left join supplier c on a.id_supplier = c.id_supplier
		where a.id_pemesanan_header = $1 loop 
		if record_pemesanan_header.nominal_uang_muka <=0 then 
			return 'uang muka harus lebih besar dari 0';
		else 
			insert into jurnal_header (created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi)
			values (now(), record_pemesanan_header.user_id_created,'J'||record_pemesanan_header.no_pemesanan, record_pemesanan_header.tgl_pemesanan, record_pemesanan_header.keterangan, record_pemesanan_header.id_pemesanan_header,'pemesanan')
			returning id_jurnal_header into id_jurnal; 
			insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
			values (now(),record_pemesanan_header.user_id_created, id_jurnal, record_pemesanan_header.id_akun_uang_muka_pembelian, record_pemesanan_header.nominal_uang_muka, 0);
			insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
			values (now(),record_pemesanan_header.user_id_created, id_jurnal, record_pemesanan_header.id_akun_kas, 0,record_pemesanan_header.nominal_uang_muka);
			return 'berhasil membuat jurnal';
		end if;
		i=i+1;
	end loop;
	if i=0 then 
		return 'Data tidak ditemukan';
	end if;
	EXCEPTION WHEN unique_violation THEN
		return 'Data gagal masuk ada duplikasi data';
	WHEN foreign_key_violation THEN
		return 'Ada yang salah dari beberapa referensi data yang dimasukkan, silakan coba lagi';
	WHEN not_null_violation THEN
		return 'Data gagal masuk, ada isian mandatory yang kosong';	
end;
$_$;


--
-- Name: jurnal_pemesanan_penjualan(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.jurnal_pemesanan_penjualan(bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	record_pemesanan_penjualan_header record;
	record_pemesanan_penjualan_detail record;
	total_pemesanan numeric;
	i integer;
	id_jurnal bigint; 
	
begin
	i=0;
	for record_pemesanan_penjualan_header in
		select a.*, b.id_akun_piutang from pemesanan_penjualan_header a
		left join pelanggan b on a.id_pelanggan = b.id_pelanggan
		where id_pemesanan_penjualan_header = $1 
	loop 
		insert into jurnal_header (created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi)
		values (now(), record_pemesanan_penjualan_header.user_id_created, 'J'||record_pemesanan_penjualan_header.no_pemesanan_penjualan_header, record_pemesanan_penjualan_header.tgl_pemesanan, record_pemesanan_penjualan_header.keterangan, record_pemesanan_penjualan_header.id_pemesanan_penjualan_header, 'pemesanan penjualan')
		returning id_jurnal_header into id_jurnal;
		total_pemesanan = 0;
		for record_pemesanan_penjualan_detail in 
			select * from pemesanan_penjualan_detail
			where id_pemesanan_penjualan_header = $1
		loop
			total_pemesanan = total_pemesanan + record_pemesanan_penjualan_detail.kuantitas * record_pemesanan_penjualan_detail.harga_satuan;
		end loop;
		insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
		values (now(), record_pemesanan_penjualan_header.user_id_created, id_jurnal, record_pemesanan_penjualan_header.id_akun_piutang, total_pemesanan, 0);
		for record_pemesanan_penjualan_detail in
			select a.*, b.id_akun_penjualan from pemesanan_penjualan_detail a
			left join item b on a.id_item = b.id_item
			where a.id_pemesanan_penjualan_header = $1
		loop
			insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
			values (now(), record_pemesanan_penjualan_header.user_id_created, id_jurnal, record_pemesanan_penjualan_detail.id_akun_penjualan, 0, record_pemesanan_penjualan_detail.kuantitas * record_pemesanan_penjualan_detail.harga_satuan);
		end loop;
		i = i + 1;
		return 'Jurnal Sukses dibuat';
	end loop;
		
	if i=0 then
		return 'Data tidak ditemukan';
	end if;
	EXCEPTION WHEN unique_violation THEN
		return 'Data gagal masuk ada duplikasi data';
	WHEN foreign_key_violation THEN
		return 'Ada yang salah dari beberapa referensi data yang dimasukkan, silakan coba lagi';
	WHEN not_null_violation THEN
		return 'Data gagal masuk, ada isian mandatory yang kosong';	
end;
$_$;


--
-- Name: jurnal_penerimaan(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.jurnal_penerimaan(bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	record_penerimaan_header record;
	record_penerimaan_detail record; 
	i integer;
	id_jurnal bigint; 
	id_akun_ppn_masukan bigint;
	total_penerimaan numeric;
	nominal_utang numeric;
	total_ppn numeric;
	
begin
	select id_akun into id_akun_ppn_masukan from akun_default where id_akun_default = 'ppn masukan';
	if id_akun_ppn_masukan ISNULL then
		return 'Akun PPN Masukan Belum Diisi';
	else
		i=0;
		for record_penerimaan_header in select * from penerimaan_header a left join pemesanan_header b on a.id_pemesanan_header=b.id_pemesanan_header left join supplier c on b.id_supplier = c.id_supplier where a.id_penerimaan_header = $1 loop 
			insert into jurnal_header (created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi )
			values (now(),record_penerimaan_header.user_id_created, 'J'||record_penerimaan_header.no_penerimaan, record_penerimaan_header.tgl_penerimaan, record_penerimaan_header.keterangan, record_penerimaan_header.id_penerimaan_header, 'penerimaan') returning id_jurnal_header into id_jurnal;
			total_penerimaan = 0;
			total_ppn = 0;
			for record_penerimaan_detail in select * from penerimaan_detail a left join item b on a.id_item = b.id_item where id_penerimaan_header = $1 loop
				insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
				values (now(), record_penerimaan_header.user_id_created, id_jurnal, record_penerimaan_detail.id_akun_persediaan, record_penerimaan_detail.kuantitas*(record_penerimaan_detail.base_price),0);
				total_penerimaan = total_penerimaan + record_penerimaan_detail.kuantitas*(record_penerimaan_detail.base_price);
				total_ppn = total_ppn + record_penerimaan_detail.kuantitas*record_penerimaan_detail.ppn;
			end loop;
			insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
			values (now(), record_penerimaan_header.user_id_created, id_jurnal,id_akun_ppn_masukan,total_ppn,0);
			nominal_utang = total_penerimaan + total_ppn - record_penerimaan_header.nominal_uang_muka;
			insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
			values (now(), record_penerimaan_header.user_id_created, id_jurnal,record_penerimaan_header.id_akun_uang_muka_pembelian,0,record_penerimaan_header.nominal_uang_muka);
			insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
			values (now(), record_penerimaan_header.user_id_created, id_jurnal,record_penerimaan_header.id_akun_hutang,0,nominal_utang);
			return 'Data berhasil membuat jurnal';
			i=i+1;
		end loop;
		if i=0 then 
			return 'Data tidak ditemukan';
		end if;
	end if;
	EXCEPTION WHEN unique_violation THEN
		return 'Data gagal masuk ada duplikasi data';
	WHEN foreign_key_violation THEN
		return 'Ada yang salah dari beberapa referensi data yang dimasukkan, silakan coba lagi';
	WHEN not_null_violation THEN
		return 'Data gagal masuk, ada isian mandatory yang kosong';	
end;
$_$;


--
-- Name: jurnal_pengeluaran_biaya(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.jurnal_pengeluaran_biaya(bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	record_pengeluaran_biaya record;
	i integer;
	id_jurnal bigint; 
	
begin
	i=0;
	for record_pengeluaran_biaya in 
		select a.*, b.id_akun_kas, c.id_akun_biaya from pengeluaran_biaya a 
		left join kas b on a.id_kas = b.id_kas
		left join biaya c on a.id_biaya = c.id_biaya
		where a.id_pengeluaran_biaya = $1
	loop
		insert into jurnal_header (created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi)
		values (now(), record_pengeluaran_biaya.user_id_created, 'J'|| record_pengeluaran_biaya.no_pengeluaran_biaya, record_pengeluaran_biaya.tgl_pengeluaran_biaya, record_pengeluaran_biaya.keterangan, record_pengeluaran_biaya.id_pengeluaran_biaya, 'pengeluaran biaya') returning id_jurnal_header into id_jurnal;
		insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet,kredit)
		values (now(), record_pengeluaran_biaya.user_id_created, id_jurnal, record_pengeluaran_biaya.id_akun_biaya, record_pengeluaran_biaya.nominal,0);
		insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet,kredit)
		values (now(), record_pengeluaran_biaya.user_id_created, id_jurnal, record_pengeluaran_biaya.id_akun_kas,0, record_pengeluaran_biaya.nominal);
		i=i+1;
		return 'Jurnal berhasil dibuat';
	end loop;
	if i=0 then
		return 'Data tidak ditemukan';
	end if;
	EXCEPTION WHEN unique_violation THEN
		return 'Data gagal masuk ada duplikasi data';
	WHEN foreign_key_violation THEN
		return 'Ada yang salah dari beberapa referensi data yang dimasukkan, silakan coba lagi';
	WHEN not_null_violation THEN
		return 'Data gagal masuk, ada isian mandatory yang kosong';	
end;
$_$;


--
-- Name: jurnal_pengiriman(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.jurnal_pengiriman(bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	record_pengiriman_header record;
	record_pengiriman_detail record;
	i integer;
	id_jurnal bigint; 
	
begin
	i=0;
	for record_pengiriman_header in
		select * from pengiriman_header 
		where id_pengiriman_header = $1 
	loop 
		insert into jurnal_header (created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi)
		values (now(), record_pengiriman_header.user_id_created, 'J'||record_pengiriman_header.no_pengiriman, record_pengiriman_header.tgl_pengiriman, record_pengiriman_header.keterangan, record_pengiriman_header.id_pengiriman_header, 'pengiriman')
		returning id_jurnal_header into id_jurnal;
		
		for record_pengiriman_detail in
			select a.id_pengiriman_detail, b.id_akun_hpp, b.id_akun_persediaan, sum (a.kuantitas * c.harga_satuan ) as hpp from pengambilan a
			left join item b on a.id_item = b.id_item
			left join persediaan c on a.id_persediaan_header = c.id_persediaan_header
			where a.id_pengiriman_detail in (select id_pengiriman_detail from pengiriman_detail where id_pengiriman_header = $1)
			group by a.id_pengiriman_detail, b.id_akun_hpp, b.id_akun_persediaan
		loop
			insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
			values (now(), record_pengiriman_header.user_id_created, id_jurnal, record_pengiriman_detail.id_akun_hpp, record_pengiriman_detail.hpp, 0);
			insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
			values (now(), record_pengiriman_header.user_id_created, id_jurnal, record_pengiriman_detail.id_akun_persediaan, 0, record_pengiriman_detail.hpp);
		end loop;
		i = i + 1;
		return 'Jurnal Sukses dibuat';
	end loop;
		
	if i=0 then
		return 'Data tidak ditemukan';
	end if;
	EXCEPTION WHEN unique_violation THEN
		return 'Data gagal masuk ada duplikasi data';
	WHEN foreign_key_violation THEN
		return 'Ada yang salah dari beberapa referensi data yang dimasukkan, silakan coba lagi';
	WHEN not_null_violation THEN
		return 'Data gagal masuk, ada isian mandatory yang kosong';	
end;
$_$;


--
-- Name: jurnal_penjualan_tunai(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.jurnal_penjualan_tunai(bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	record_penjualan_tunai_header record;
	record_penjualan_tunai_detail record;
	i integer;
	id_jurnal bigint; 
	total_penjualan numeric;
	record_persediaan record;
	
begin
	i=0;
	for record_penjualan_tunai_header in select * from penjualan_tunai_header a
		left join kas b on a.id_kas = b.id_kas
		where id_penjualan_tunai_header = $1
	loop
		insert into jurnal_header (created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi)
		values (now (), record_penjualan_tunai_header.user_id_created, 'J' || record_penjualan_tunai_header.no_penjualan_header, record_penjualan_tunai_header.tgl_penjualan, record_penjualan_tunai_header.keterangan, record_penjualan_tunai_header.id_penjualan_tunai_header, 'penjualan tunai') returning id_jurnal_header into id_jurnal;
		total_penjualan = 0;
		for record_penjualan_tunai_detail in select * from penjualan_tunai_detail a 
			left join item b on a.id_item = b.id_item
			where id_penjualan_tunai_header = $1
		loop 
			total_penjualan = total_penjualan + record_penjualan_tunai_detail.kuantitas * record_penjualan_tunai_detail.harga_jual;
		end loop;
		insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
		values (now(), record_penjualan_tunai_detail.user_id_created, id_jurnal, record_penjualan_tunai_header.id_akun_kas, total_penjualan, 0);
		for record_penjualan_tunai_detail in select * from penjualan_tunai_detail a
			left join item b on a.id_item = b.id_item
			where id_penjualan_tunai_header = $1
		loop
			insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
			values (now(), record_penjualan_tunai_detail.user_id_created, id_jurnal, record_penjualan_tunai_detail.id_akun_penjualan, 0, record_penjualan_tunai_detail.kuantitas*record_penjualan_tunai_detail.harga_jual);
		end loop;
		for record_persediaan in select a.id_penjualan_tunai_detail, a.id_item, c.id_akun_hpp, c.id_akun_persediaan,
			sum(a.kuantitas * b.harga_satuan) as total_hpp from pengambilan a
			left join persediaan b on a.id_persediaan_header = b.id_persediaan_header
			left join item c on a.id_item = c.id_item
			where a.id_penjualan_tunai_detail in (select id_penjualan_tunai_detail from penjualan_tunai_detail where id_penjualan_tunai_header = $1)
			group by a.id_penjualan_tunai_detail, a.id_item, c.id_akun_hpp, c.id_akun_persediaan
		loop
			insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
			values (now(), record_penjualan_tunai_header.user_id_created, id_jurnal, record_persediaan.id_akun_hpp, record_persediaan.total_hpp, 0);
			insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
			values (now(), record_penjualan_tunai_header.user_id_created, id_jurnal, record_persediaan.id_akun_persediaan, 0, record_persediaan.total_hpp);
		end loop;
		i=i+1;
		return 'Jurnal berhasil dibuat';
	end loop;
	
	
	if i=0 then
		return 'Data tidak ditemukan';
	end if;
	EXCEPTION WHEN unique_violation THEN
		return 'Data gagal masuk ada duplikasi data';
	WHEN foreign_key_violation THEN
		return 'Ada yang salah dari beberapa referensi data yang dimasukkan, silakan coba lagi';
	WHEN not_null_violation THEN
		return 'Data gagal masuk, ada isian mandatory yang kosong';	
end;
$_$;


--
-- Name: jurnal_penutup(date, text, bigint, numeric); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.jurnal_penutup(date, text, bigint, numeric) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	nomor_jurnal character varying;
	id_jurnal bigint;
	laba_ditahan bigint;
	laba_rugi bigint;
	laba numeric;
	pendapatan numeric;
	beban numeric;
	data_closing record;
	tgl date;
	retained numeric;
	id_trans bigint;
	n bigint;
begin
	select (date_trunc('month',$1)+interval '1 month - 1 day')::date into tgl; 
	if $1 != tgl THEN 
		return 'Tanggal Bukan Akhir Bulan';
	else 
		select id_akun into laba_ditahan from akun_default where id_akun_default = 'laba ditahan';
		select id_akun into laba_rugi from akun_default where id_akun_default = 'laba rugi';
		if laba_ditahan isnull or laba_rugi isnull then 
			return 'Akun belum disetting';
		else
			nomor_jurnal = 'CLO' || $1::text;
			select count(id_jurnal_header) into n from jurnal_header where no_jurnal = nomor_jurnal;
			if n > 0 then 
				return 'Jurnal sudah dibuat';
			end if;
			select max(id_transaksi) into id_trans from jurnal_header where jenis_transaksi = 'closing';
			if id_trans ISNULL then 
				id_trans = 1;
			else
				id_trans = id_trans + 1;
			end if;
			insert into jurnal_header (created_at,updated_at, user_id_created, user_id_updated, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi)
			values (now(),now(),$3,$3, nomor_jurnal, $1, $2, id_trans, 'closing') returning id_jurnal_header into id_jurnal;
			
			pendapatan = 0; 
			beban = 0;
			
			for data_closing in select jd.id_akun,ja.posisi,SUM(jd.debet-jd.kredit) as saldo
				from jurnal_detail jd
				left join jurnal_header jh on jd.id_jurnal_header=jh.id_jurnal_header
				left join akun a on a.id_akun=jd.id_akun
				left join jenis_akun ja on a.id_jenis_akun=ja.id_jenis_akun
				where (ja.kode_tipe_akun like '4%' or ja.kode_tipe_akun like '5%' or ja.kode_tipe_akun like '6%' or ja.kode_tipe_akun like '7%' or ja.kode_tipe_akun like '8%')
				and (jh.tgl_jurnal between to_date($1::text,'YYYY-MM') and $1) 
				group by jd.id_akun, ja.posisi
				loop
					if data_closing.posisi='D' then 
					--beban
						beban = beban + data_closing.saldo;
						insert into jurnal_detail(created_at,updated_at,user_id_created,user_id_updated,id_jurnal_header,id_akun,debet,kredit)
						values (now(),now(),$3,$3,id_jurnal,laba_rugi, data_closing.saldo, 0);
						insert into jurnal_detail(created_at,updated_at,user_id_created,user_id_updated,id_jurnal_header,id_akun,debet,kredit)
						values (now(),now(),$3,$3,id_jurnal,data_closing.id_akun, 0, data_closing.saldo);
					else
					--jurnal
						pendapatan = pendapatan + (-1*data_closing.saldo);
						insert into jurnal_detail(created_at,updated_at,user_id_created,user_id_updated,id_jurnal_header,id_akun,debet,kredit)
						values (now(),now(),$3,$3,id_jurnal,data_closing.id_akun, (data_closing.saldo*-1), 0);
						insert into jurnal_detail(created_at,updated_at,user_id_created,user_id_updated,id_jurnal_header,id_akun,debet,kredit)
						values (now(),now(),$3,$3,id_jurnal,laba_rugi, 0, (data_closing.saldo*-1));
					end if;
				end loop;
				laba = pendapatan - beban;
				retained = ($4/100)* laba;
				if retained >= 0 then
					insert into jurnal_detail(created_at,updated_at,user_id_created,user_id_updated,id_jurnal_header,id_akun,debet,kredit)
					values (now(),now(),$3,$3,id_jurnal, laba_rugi, retained, 0);
					insert into jurnal_detail(created_at,updated_at,user_id_created,user_id_updated,id_jurnal_header,id_akun,debet,kredit)
					values (now(),now(),$3,$3,id_jurnal, laba_ditahan, 0, retained);
				else
					insert into jurnal_detail(created_at,updated_at,user_id_created,user_id_updated,id_jurnal_header,id_akun,debet,kredit)
					values (now(),now(),$3,$3,id_jurnal, laba_ditahan, (-1*retained), 0);
					insert into jurnal_detail(created_at,updated_at,user_id_created,user_id_updated,id_jurnal_header,id_akun,debet,kredit)
					values (now(),now(),$3,$3,id_jurnal, laba_rugi, 0, (-1*retained));
				end if;
				return 'Jurnal Berhasil';
		end if;
	end if;
end;
$_$;


--
-- Name: jurnal_perolehan(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.jurnal_perolehan(bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	record_perolehan_header record;
	record_perolehan_detail record;
	i integer;
	akun_kas bigint;
	nom_kas numeric;
	akun_utang bigint;
	nom_utang numeric;
	id_jurnal bigint; 
	total_aset numeric;
	total_perolehan numeric;
begin
	i=0;
	for record_perolehan_header in 
		select a.*, b.id_akun_kas, c.id_akun_hutang from perolehan_aset_header a 
		left join kas b on a.id_kas = b.id_kas 
		left join vendor c on a.id_vendor = c.id_vendor
		where a.id_perolehan_aset_header = $1 loop 
		if record_perolehan_header.nominal_kas <=0 then 
			return 'uang kas harus lebih besar dari 0';
		else 
			select sum(harga_perolehan * kuantitas) into total_perolehan from perolehan_aset_detail where id_perolehan_aset_header = $1;
			if record_perolehan_header.nominal_kas > total_perolehan THEN
				return 'Uang kas tidak boleh lebih besar daripada total perolehan aset';
			else
				insert into jurnal_header (created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi)
				values (now(), record_perolehan_header.user_id_created,'J'||record_perolehan_header.no_perolehan_aset, record_perolehan_header.tgl_perolehan_aset, record_perolehan_header.keterangan, record_perolehan_header.id_perolehan_aset_header,'perolehan aset')
				returning id_jurnal_header into id_jurnal;
				total_aset = 0;
				for record_perolehan_detail in select a.*, b.id_akun_aktiva_tetap from perolehan_aset_detail as a 
					left join aset as b on a.id_aset=b.id_aset
					where id_perolehan_aset_header = $1
				loop
					insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
					values (now(),record_perolehan_header.user_id_created, id_jurnal, record_perolehan_detail.id_akun_aktiva_tetap, record_perolehan_detail.kuantitas*record_perolehan_detail.harga_perolehan, 0);	
					total_aset = total_aset + record_perolehan_detail.kuantitas*record_perolehan_detail.harga_perolehan;
				end loop;
				nom_utang = total_aset - record_perolehan_header.nominal_kas;
				
				insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
				values (now(),record_perolehan_header.user_id_created, id_jurnal, record_perolehan_header.id_akun_kas, 0, record_perolehan_header.nominal_kas);
				insert into jurnal_detail (created_at,user_id_created, id_jurnal_header,id_akun, debet, kredit)
				values (now(),record_perolehan_header.user_id_created, id_jurnal, record_perolehan_header.id_akun_hutang, 0,nom_utang);
				return 'berhasil membuat jurnal';
			end if;
			
		end if;
		i=i+1;
	end loop;
	if i=0 then 
		return 'Data tidak ditemukan';
	end if;
	EXCEPTION WHEN unique_violation THEN
		return 'Data gagal masuk ada duplikasi data';
	WHEN foreign_key_violation THEN
		return 'Ada yang salah dari beberapa referensi data yang dimasukkan, silakan coba lagi';
	WHEN not_null_violation THEN
		return 'Data gagal masuk, ada isian mandatory yang kosong';	
end;
$_$;


--
-- Name: jurnal_produksi(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.jurnal_produksi(bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	record_produksi_header record;
	record_produksi_detail_bahan_baku record;
	record_produksi_detail_bop record;
	record_produksi_detail_output record;
	record_produksi_detail_tenaga_kerja record;
	
	i integer;
	id_jurnal bigint; 
	total_produksi numeric;
	
begin
	i=0;
	for record_produksi_header in select * from produksi_header where id_produksi_header = $1 and status = 'done' loop 
		insert into jurnal_header (created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi) 
		values (now(), record_produksi_header.user_id_created, 'J'|| record_produksi_header.no_produksi, record_produksi_header.tgl_produksi, record_produksi_header.keterangan, record_produksi_header.id_produksi_header, 'produksi') returning id_jurnal_header into id_jurnal;
		for record_produksi_detail_output in select a.* , b.id_akun_persediaan from persediaan a left join item b on a.id_item = b.id_item where a.id_produksi_detail_output in (select id_produksi_detail_output from produksi_detail_output where id_produksi_header = $1) loop 
			insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
			values (now(), record_produksi_header.user_id_created, id_jurnal, record_produksi_detail_output.id_akun_persediaan, record_produksi_detail_output.kuantitas*record_produksi_detail_output.harga_satuan, 0);		
		end loop;
		for record_produksi_detail_bahan_baku in select c.id_akun_persediaan, sum(d.harga_satuan*a.kuantitas) as total_bahan_baku from pengambilan a left join produksi_detail_bhn_baku b on a.id_produksi_detail_bhn_baku = b.id_produksi_detail_bhn_baku left join item c on a.id_item = c.id_item left join persediaan d on a.id_persediaan_header = d.id_persediaan_header where b.id_produksi_header = $1 group by c.id_akun_persediaan loop 
			insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
			values (now(), record_produksi_header.user_id_created, id_jurnal, record_produksi_detail_bahan_baku.id_akun_persediaan, 0, record_produksi_detail_bahan_baku.total_bahan_baku);
		end loop;
		for record_produksi_detail_bop in select c.id_akun_persediaan, sum(d.harga_satuan*a.kuantitas) as total_bop from pengambilan a left join produksi_detail_bop b on a.id_produksi_detail_bop = b.id_produksi_detail_bop left join item c on a.id_item = c.id_item left join persediaan d on a.id_persediaan_header = d.id_persediaan_header where b.id_produksi_header = $1 group by c.id_akun_persediaan loop 
			insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
			values (now(), record_produksi_header.user_id_created, id_jurnal, record_produksi_detail_bop.id_akun_persediaan, 0, record_produksi_detail_bop.total_bop);
		end loop;
		for record_produksi_detail_tenaga_kerja in select b.id_akun_biaya_upah, b.id_akun_utang_upah, sum (a.biaya_tenaga_kerja) as total_btk from produksi_detail_tenaga_kerja a left join pekerja b on a.id_pekerja = b.id_pekerja where id_produksi_header = $1 group by b.id_akun_biaya_upah, b.id_akun_utang_upah loop
			insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
			values (now(), record_produksi_header.user_id_created, id_jurnal, record_produksi_detail_tenaga_kerja.id_akun_biaya_upah, 0, record_produksi_detail_tenaga_kerja.total_btk);
			insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
			values (now(),record_produksi_header.user_id_created, id_jurnal, record_produksi_detail_tenaga_kerja.id_akun_biaya_upah, record_produksi_detail_tenaga_kerja.total_btk, 0);
			insert into jurnal_detail (created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
			values (now(), record_produksi_header.user_id_created, id_jurnal, record_produksi_detail_tenaga_kerja.id_akun_utang_upah, 0, record_produksi_detail_tenaga_kerja.total_btk);
		end loop;
		return 'Jurnal sukses';
		i=i+1;
	end loop;
	
	
	if i=0 then
		return 'Data tidak ditemukan';
	end if;
	EXCEPTION WHEN unique_violation THEN
		return 'Data gagal masuk ada duplikasi data';
	WHEN foreign_key_violation THEN
		return 'Ada yang salah dari beberapa referensi data yang dimasukkan, silakan coba lagi';
	WHEN not_null_violation THEN
		return 'Data gagal masuk, ada isian mandatory yang kosong';	
end;
$_$;


--
-- Name: kode_item(character varying); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.kode_item(character varying) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	kodeitem character varying; 
	urutan character varying;
	
begin
	select to_char(substring(kode_item,3,3)::integer+1,'FM009') into urutan from item where jenis_item=$1 order by kode_item desc limit 1;
	if urutan isnull then 
		urutan='001';
	end if;
	if $1='Bahan Baku' then 
		kodeitem='BB'||urutan;
	else 
		if $1='Barang Dalam Proses' then 
			kodeitem='BD'||urutan;
		else
			if $1='Barang Jadi' then 
				kodeitem='BJ'||urutan;
			else
				if $1='Bahan Penolong' then 
					kodeitem='BP'||urutan;
				end if;
			end if;
		end if;
	end if;
	return kodeitem;
end;
$_$;


--
-- Name: kode_pelanggan(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.kode_pelanggan() RETURNS character varying
    LANGUAGE plpgsql
    AS $$
DECLARE
	kode_pelanggan character varying; 
	
begin
	select 'CST'|| substring(random()::text,3,4) into kode_pelanggan;
	return kode_pelanggan;
end;
$$;


--
-- Name: laba_rugi_beban(date, date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.laba_rugi_beban(date, date) RETURNS TABLE(kode_akun character varying, nama_akun character varying, is_group boolean, saldo numeric)
    LANGUAGE sql
    AS $_$
select  a.kode_akun, a.nama_akun, b.is_group, coalesce (c.saldo, 0.00) as saldo from akun a 
left join jenis_akun b on a.id_jenis_akun = b.id_jenis_akun
left join (
	select jd.id_akun, sum (jd.debet - jd.kredit) as saldo from jurnal_detail as jd 
	left join jurnal_header	jh on jd.id_jurnal_header = jh.id_jurnal_header
	where (jh.tgl_jurnal between $1 and $2) AND jh.jenis_transaksi != 'closing'
	group by jd.id_akun
) c on a.id_akun = c.id_akun 
where b.kode_tipe_akun ilike '6%' or b.kode_tipe_akun ilike '8%' order by a.kode_akun 
$_$;


--
-- Name: laba_rugi_hpp(date, date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.laba_rugi_hpp(date, date) RETURNS TABLE(kode_akun character varying, nama_akun character varying, is_group boolean, saldo numeric)
    LANGUAGE sql
    AS $_$
select  a.kode_akun, a.nama_akun, b.is_group, coalesce (c.saldo, 0.00) as saldo from akun a 
left join jenis_akun b on a.id_jenis_akun = b.id_jenis_akun
left join (
	select jd.id_akun, sum (jd.debet - jd.kredit) as saldo from jurnal_detail as jd 
	left join jurnal_header	jh on jd.id_jurnal_header = jh.id_jurnal_header
	where (jh.tgl_jurnal between $1 and $2) AND jh.jenis_transaksi != 'closing'
	group by jd.id_akun
) c on a.id_akun = c.id_akun 
where b.kode_tipe_akun ilike '5%' order by a.kode_akun 
$_$;


--
-- Name: laba_rugi_pendapatan(date, date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.laba_rugi_pendapatan(date, date) RETURNS TABLE(kode_akun character varying, nama_akun character varying, is_group boolean, saldo numeric)
    LANGUAGE sql
    AS $_$
select  a.kode_akun, a.nama_akun, b.is_group, coalesce (c.saldo, 0.00) as saldo from akun a 
left join jenis_akun b on a.id_jenis_akun = b.id_jenis_akun
left join (
	select jd.id_akun, sum (jd.kredit - jd.debet) as saldo from jurnal_detail as jd 
	left join jurnal_header	jh on jd.id_jurnal_header = jh.id_jurnal_header
	where (jh.tgl_jurnal between $1 and $2) AND jh.jenis_transaksi != 'closing'
	group by jd.id_akun
) c on a.id_akun = c.id_akun 
where b.kode_tipe_akun ilike '4%' order by a.kode_akun 
$_$;


--
-- Name: laba_rugi_pendapatan_lain(date, date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.laba_rugi_pendapatan_lain(date, date) RETURNS TABLE(kode_akun character varying, nama_akun character varying, is_group boolean, saldo numeric)
    LANGUAGE sql
    AS $_$
select  a.kode_akun, a.nama_akun, b.is_group, coalesce (c.saldo, 0.00) as saldo from akun a 
left join jenis_akun b on a.id_jenis_akun = b.id_jenis_akun
left join (
	select jd.id_akun, sum (jd.kredit - jd.debet) as saldo from jurnal_detail as jd 
	left join jurnal_header	jh on jd.id_jurnal_header = jh.id_jurnal_header
	where (jh.tgl_jurnal between $1 and $2) AND jh.jenis_transaksi != 'closing'
	group by jd.id_akun
) c on a.id_akun = c.id_akun 
where b.kode_tipe_akun ilike '7%' order by a.kode_akun 
$_$;


--
-- Name: neraca_aktiva(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.neraca_aktiva(date) RETURNS TABLE(kode_akun character varying, nama_akun character varying, is_group boolean, saldo numeric)
    LANGUAGE sql
    AS $_$
select  a.kode_akun, a.nama_akun, b.is_group, coalesce (c.saldo, 0.00) as saldo from akun a 
left join jenis_akun b on a.id_jenis_akun = b.id_jenis_akun
left join (
	select jd.id_akun, sum (jd.debet - jd.kredit) as saldo from jurnal_detail as jd 
	left join jurnal_header	jh on jd.id_jurnal_header = jh.id_jurnal_header
	where jh.tgl_jurnal between '2024-01-01'::date and $1
	group by jd.id_akun
) c on a.id_akun = c.id_akun 
where b.kode_tipe_akun ilike '1%' order by a.kode_akun 
$_$;


--
-- Name: neraca_kewajiban(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.neraca_kewajiban(date) RETURNS TABLE(kode_akun character varying, nama_akun character varying, is_group boolean, saldo numeric)
    LANGUAGE sql
    AS $_$
select  a.kode_akun, a.nama_akun, b.is_group, coalesce (c.saldo, 0.00) as saldo from akun a 
left join jenis_akun b on a.id_jenis_akun = b.id_jenis_akun
left join (
	select jd.id_akun, sum (jd.kredit - jd.debet) as saldo from jurnal_detail as jd 
	left join jurnal_header	jh on jd.id_jurnal_header = jh.id_jurnal_header
	where jh.tgl_jurnal between '2024-01-01'::date and $1
	group by jd.id_akun
) c on a.id_akun = c.id_akun 
where b.kode_tipe_akun ilike '2%' order by a.kode_akun 
$_$;


--
-- Name: neraca_labarugi(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.neraca_labarugi(date) RETURNS TABLE(saldo numeric)
    LANGUAGE sql
    AS $_$
select sum(coalesce(c.saldo,0.00)) as saldo from akun a
left join jenis_akun b on a.id_jenis_akun = b.id_jenis_akun
left join (
	select jd.id_akun, sum (jd.kredit - jd.debet) as saldo from jurnal_detail as jd 
	left join jurnal_header	jh on jd.id_jurnal_header = jh.id_jurnal_header
	where jh.tgl_jurnal between '2024-01-01'::date and $1
	group by jd.id_akun
) c on a.id_akun = c.id_akun 

where b.kode_tipe_akun ilike '4%' 
or b.kode_tipe_akun ilike '5%' 
or b.kode_tipe_akun ilike '6%' 
or b.kode_tipe_akun ilike '7%'
or b.kode_tipe_akun ilike '8%'

$_$;


--
-- Name: neraca_modal(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.neraca_modal(date) RETURNS TABLE(kode_akun character varying, nama_akun character varying, is_group boolean, saldo numeric)
    LANGUAGE sql
    AS $_$
select  a.kode_akun, a.nama_akun, b.is_group, coalesce (c.saldo, 0.00) as saldo from akun a 
left join jenis_akun b on a.id_jenis_akun = b.id_jenis_akun
left join (
	select jd.id_akun, sum (jd.kredit - jd.debet) as saldo from jurnal_detail as jd 
	left join jurnal_header	jh on jd.id_jurnal_header = jh.id_jurnal_header
	where jh.tgl_jurnal between '2024-01-01'::date and $1
	group by jd.id_akun
) c on a.id_akun = c.id_akun 
where b.kode_tipe_akun ilike '3%' order by a.kode_akun 
$_$;


--
-- Name: no_jurnal_umum(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.no_jurnal_umum(date) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	i integer;
	nojurnal character varying; 
	urutan integer;
	
begin
	SELECT no_jurnal into nojurnal from jurnal_header where tgl_jurnal=$1;
	if nojurnal isnull then
		return 'JU.'||to_char($1,'YYYYMMDD')||'.0001';
	else
		select right (no_jurnal,4)::integer into urutan from jurnal_header
		where tgl_jurnal=$1
		order by right (no_jurnal,4)::integer DESC;
		urutan=urutan+1;
		return 'JU.'||to_char($1,'YYYYMMDD')||'.'||to_char(urutan,'FM9990999');
	end if;
end;
$_$;


--
-- Name: no_pa(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.no_pa(date) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	nomor CHARACTER varying;
	urut CHARACTER varying;
	n INTEGER;
begin
	select count(id_perolehan_aset_header) into n from perolehan_aset_header where tgl_perolehan_aset = $1;
	if n = 0 
		then urut = '001' ;
	else 
		n = n + 1; 
		urut = to_char(n, 'FM009');
	end if;
	nomor='PA'||to_char($1,'YYYYMMDD')||urut;
	return nomor;
end;
$_$;


--
-- Name: no_pasan(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.no_pasan(date) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	nomor CHARACTER varying;
	urut CHARACTER varying;
	n INTEGER;
begin
	select count(id_pelepasan_aset) into n from pelepasan_aset where tgl_pelepasan_aset = $1;
	if n = 0 
		then urut = '001' ;
	else 
		n = n + 1; 
		urut = to_char(n, 'FM009');
	end if;
	nomor='PLA'||to_char($1,'YYYYMMDD')||urut;
	return nomor;
end;
$_$;


--
-- Name: no_pe(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.no_pe(date) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	nomor CHARACTER varying;
	urut CHARACTER varying;
	n INTEGER;
begin
	select count(id_pemesanan_header) into n from pemesanan_header where tgl_pemesanan = $1;
	if n = 0 
		then urut = '001' ;
	else 
		n = n + 1; 
		urut = to_char(n, 'FM009');
	end if;
	nomor='NP'||to_char($1,'YYYYMMDD')||urut;
	return nomor;
end;
$_$;


--
-- Name: no_pela(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.no_pela(date) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	nomor CHARACTER varying;
	urut CHARACTER varying;
	n INTEGER;
begin
	select count(id_pelunasan_aset) into n from pelunasan_aset where tgl_pelunasan_aset = $1;
	if n = 0 
		then urut = '001' ;
	else 
		n = n + 1; 
		urut = to_char(n, 'FM009');
	end if;
	nomor='PA'||to_char($1,'YYYYMMDD')||urut;
	return nomor;
end;
$_$;


--
-- Name: no_pelunasan(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.no_pelunasan(date) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	nomor CHARACTER varying;
	urut CHARACTER varying;
	n INTEGER;
begin
	select count(id_pelunasan) into n from pelunasan_pembelian where tgl_pelunasan = $1;
	if n = 0 
		then urut = '001' ;
	else 
		n = n + 1; 
		urut = to_char(n, 'FM009');
	end if;
	nomor='PEL'||to_char($1,'YYYYMMDD')||urut;
	return nomor;
end;
$_$;


--
-- Name: no_pelunasanpe(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.no_pelunasanpe(date) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	nomor CHARACTER varying;
	urut CHARACTER varying;
	n INTEGER;
begin
	select count(id_pelunasan_kredit) into n from pelunasan_kredit where tgl_pelunasan = $1;
	if n = 0 
		then urut = '001' ;
	else 
		n = n + 1; 
		urut = to_char(n, 'FM009');
	end if;
	nomor='KRE'||to_char($1,'YYYYMMDD')||urut;
	return nomor;
end;
$_$;


--
-- Name: no_pembayaran_upah(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.no_pembayaran_upah(date) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	nomor CHARACTER varying;
	urut CHARACTER varying;
	n INTEGER;
begin
	select count(id_pembayaran_upah) into n from pembayaran_upah where tgl_pembayaran = $1;
	if n = 0 
		then urut = '001' ;
	else 
		n = n + 1; 
		urut = to_char(n, 'FM009');
	end if;
	nomor='PMP'||to_char($1,'YYYYMMDD')||urut;
	return nomor;
end;
$_$;


--
-- Name: no_pembelian(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.no_pembelian(date) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	nomor CHARACTER varying;
	urut CHARACTER varying;
	n INTEGER;
begin
	select count(id_pembelian_tunai_header) into n from pembelian_tunai_header where tanggal_pembelian_tunai = $1;
	if n = 0 
		then urut = '001' ;
	else 
		n = n + 1; 
		urut = to_char(n, 'FM009');
	end if;
	nomor='PMB'||to_char($1,'YYYYMMDD')||urut;
	return nomor;
end;
$_$;


--
-- Name: no_pengeluaran(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.no_pengeluaran(date) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	nomor CHARACTER varying;
	urut CHARACTER varying;
	n INTEGER;
begin
	select count(id_pengeluaran_biaya) into n from pengeluaran_biaya where tgl_pengeluaran_biaya = $1;
	if n = 0 
		then urut = '001' ;
	else 
		n = n + 1; 
		urut = to_char(n, 'FM009');
	end if;
	nomor='PNG'||to_char($1,'YYYYMMDD')||urut;
	return nomor;
end;
$_$;


--
-- Name: no_pengiriman(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.no_pengiriman(date) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	nomor CHARACTER varying;
	urut CHARACTER varying;
	n INTEGER;
begin
	select count(id_pengiriman_header) into n from pengiriman_header where tgl_pengiriman = $1;
	if n = 0 
		then urut = '001' ;
	else 
		n = n + 1; 
		urut = to_char(n, 'FM009');
	end if;
	nomor='NPE'||to_char($1,'YYYYMMDD')||urut;
	return nomor;
end;
$_$;


--
-- Name: no_penjualan(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.no_penjualan(date) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	nomor CHARACTER varying;
	urut CHARACTER varying;
	n INTEGER;
begin
	select count(id_penjualan_tunai_header) into n from penjualan_tunai_header where tgl_penjualan = $1;
	if n = 0 
		then urut = '001' ;
	else 
		n = n + 1; 
		urut = to_char(n, 'FM009');
	end if;
	nomor='PNJ'||to_char($1,'YYYYMMDD')||urut;
	return nomor;
end;
$_$;


--
-- Name: no_po(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.no_po(date) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	nomor CHARACTER varying;
	urut CHARACTER varying;
	n INTEGER;
begin
	select count(id_pemesanan_header) into n from pemesanan_header where tgl_pemesanan = $1;
	if n = 0 
		then urut = '001' ;
	else 
		n = n + 1; 
		urut = to_char(n, 'FM009');
	end if;
	nomor='PO'||to_char($1,'YYYYMMDD')||urut;
	return nomor;
end;
$_$;


--
-- Name: no_produksi(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.no_produksi(date) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	nomor CHARACTER varying;
	urut CHARACTER varying;
	n INTEGER;
begin
	select count(id_produksi_header) into n from produksi_header where tgl_produksi = $1;
	if n = 0 
		then urut = '001' ;
	else 
		n = n + 1; 
		urut = to_char(n, 'FM009');
	end if;
	nomor='PRO'||to_char($1,'YYYYMMDD')||urut;
	return nomor;
end;
$_$;


--
-- Name: no_so(date); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.no_so(date) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	nomor CHARACTER varying;
	urut CHARACTER varying;
	n INTEGER;
begin
	select count(id_pemesanan_penjualan_header) into n from pemesanan_penjualan_header where tgl_pemesanan = $1;
	if n = 0 
		then urut = '001' ;
	else 
		n = n + 1; 
		urut = to_char(n, 'FM009');
	end if;
	nomor='SO'||to_char($1,'YYYYMMDD')||urut;
	return nomor;
end;
$_$;


--
-- Name: pengambilan_pengiriman(bigint, bigint, numeric, numeric, bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.pengambilan_pengiriman(bigint, bigint, numeric, numeric, bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	--$1 : id_pengiriman_header
	--$2 : id_item
	--$3 : kuantitas
	--$4 : harga_satuan
	--$5 : user_id
	
	stok numeric;
	record_stok record;
	id_pengiriman_dtl bigint;
	qty_pengambilan numeric;
	tgl date;
	no_png character varying;
begin
	select tgl_pengiriman, no_pengiriman INTO tgl,no_png FROM pengiriman_header WHERE id_pengiriman_header = $1;
	--cek stok
	select sum(saldo_stok) INTO stok FROM 
	(select a.*,COALESCE(b.total_pengambilan,0) as total_pengambilan, a.kuantitas-COALESCE(b.total_pengambilan,0) as saldo_stok from persediaan a
	left join(
		SELECT id_persediaan_header, sum(kuantitas) as total_pengambilan FROM pengambilan
		GROUP BY id_persediaan_header
	) b on a.id_persediaan_header = b.id_persediaan_header) x
	WHERE id_item = $2
	GROUP BY id_item;
	if $3>stok then 
		return 'Stok produk jadi yang tersedia tidak mencukupi';
	else
		INSERT INTO pengiriman_detail(id_pengiriman_header, id_item, kuantitas, harga_satuan, created_at, user_id_created)
		VALUES ($1, $2, $3, $4, NOW(), $5) returning id_pengiriman_detail INTO id_pengiriman_dtl;
		qty_pengambilan = $3;
		for record_stok in select a.*,COALESCE(b.total_pengambilan,0) as total_pengambilan, a.kuantitas-COALESCE(b.total_pengambilan,0) as saldo_stok from persediaan a
			left join(
				SELECT id_persediaan_header, sum(kuantitas) as total_pengambilan FROM pengambilan
				GROUP BY id_persediaan_header
			) b on a.id_persediaan_header = b.id_persediaan_header
			WHERE id_item = $2 and a.kuantitas-COALESCE(b.total_pengambilan,0)>0 ORDER BY tgl_persediaan
		loop
			if qty_pengambilan>=record_stok.saldo_stok and qty_pengambilan>0 then 
				INSERT INTO pengambilan(user_id_created, tgl_pengambilan, keterangan, id_item, kuantitas, id_pengiriman_detail, created_at, id_persediaan_header)
				VALUES ($5, tgl, 'Pengiriman no ' || no_png, $2, record_stok.saldo_stok, id_pengiriman_dtl, now(), record_stok.id_persediaan_header);
				qty_pengambilan = qty_pengambilan-record_stok.saldo_stok;
			else 
				if qty_pengambilan<record_stok.saldo_stok and qty_pengambilan>0 then
					INSERT INTO pengambilan(user_id_created, tgl_pengambilan, keterangan, id_item, kuantitas, id_pengiriman_detail, created_at, id_persediaan_header)
					VALUES ($5, tgl, 'Pengiriman no ' || no_png, $2, qty_pengambilan, id_pengiriman_dtl, now(), record_stok.id_persediaan_header);
					qty_pengambilan = 0;
				end if;
			end if;
		end loop;
		return 'Data Berhasil disimpan';
	end if;
end;
$_$;


--
-- Name: pengambilan_penjualan(bigint, bigint, numeric, numeric, bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.pengambilan_penjualan(bigint, bigint, numeric, numeric, bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	--$1 : id_penjualan_tunai_header
	--$2 : id_item
	--$3 : kuantitas
	--$4 : harga_jual
	--$5 : user_id
	
	stok numeric;
	record_stok record;
	id_penjualan_dtl bigint;
	qty_pengambilan numeric;
	tgl date;
	no_penjualan character varying;
begin
	select tgl_penjualan, no_penjualan_header INTO tgl,no_penjualan FROM penjualan_tunai_header WHERE id_penjualan_tunai_header = $1;
	--cek stok
	select sum(saldo_stok) INTO stok FROM 
	(select a.*,COALESCE(b.total_pengambilan,0) as total_pengambilan, a.kuantitas-COALESCE(b.total_pengambilan,0) as saldo_stok from persediaan a
	left join(
		SELECT id_persediaan_header, sum(kuantitas) as total_pengambilan FROM pengambilan
		GROUP BY id_persediaan_header
	) b on a.id_persediaan_header = b.id_persediaan_header) x
	WHERE id_item = $2
	GROUP BY id_item;
	if $3>stok then 
		return 'Stok produk jadi yang tersedia tidak mencukupi';
	else
		INSERT INTO penjualan_tunai_detail(id_penjualan_tunai_header, id_item, kuantitas, harga_jual, created_at, user_id_created)
		VALUES ($1, $2, $3, $4, NOW(), $5) returning id_penjualan_tunai_detail INTO id_penjualan_dtl;
		qty_pengambilan = $3;
		for record_stok in select a.*,COALESCE(b.total_pengambilan,0) as total_pengambilan, a.kuantitas-COALESCE(b.total_pengambilan,0) as saldo_stok from persediaan a
			left join(
				SELECT id_persediaan_header, sum(kuantitas) as total_pengambilan FROM pengambilan
				GROUP BY id_persediaan_header
			) b on a.id_persediaan_header = b.id_persediaan_header
			WHERE id_item = $2 and a.kuantitas-COALESCE(b.total_pengambilan,0)>0 ORDER BY tgl_persediaan
		loop
			if qty_pengambilan>=record_stok.saldo_stok and qty_pengambilan>0 then 
				INSERT INTO pengambilan(user_id_created, tgl_pengambilan, keterangan, id_item, kuantitas, id_penjualan_tunai_detail, created_at, id_persediaan_header)
				VALUES ($5, tgl, 'Penjualan no ' || no_penjualan, $2, record_stok.saldo_stok, id_penjualan_dtl, now(), record_stok.id_persediaan_header);
				qty_pengambilan = qty_pengambilan-record_stok.saldo_stok;
			else 
				if qty_pengambilan<record_stok.saldo_stok and qty_pengambilan>0 then
					INSERT INTO pengambilan(user_id_created, tgl_pengambilan, keterangan, id_item, kuantitas, id_penjualan_tunai_detail, created_at, id_persediaan_header)
					VALUES ($5, tgl, 'Penjualan no ' || no_penjualan, $2, qty_pengambilan, id_penjualan_dtl, now(), record_stok.id_persediaan_header);
					qty_pengambilan = 0;
				end if;
			end if;
		end loop;
		return 'Data Berhasil disimpan';
	end if;
end;
$_$;


--
-- Name: pengambilan_produksi_bhn_baku(bigint, bigint, numeric, bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.pengambilan_produksi_bhn_baku(bigint, bigint, numeric, bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	--$1 : id_produksi_header
	--$2 : id_item
	--$3 : kuantitas
	--$4 : id_user
	
	stok numeric;
	record_stok record;
	id_produksi_detail_bbb bigint;
	qty_pengambilan numeric;
	tgl date;
	no_pro character varying;
begin
	select tgl_produksi, no_produksi INTO tgl,no_pro FROM produksi_header WHERE id_produksi_header = $1;
	--cek stok
	select sum(saldo_stok) INTO stok FROM 
	(select a.*,COALESCE(b.total_pengambilan,0) as total_pengambilan, a.kuantitas-COALESCE(b.total_pengambilan,0) as saldo_stok from persediaan a
	left join(
		SELECT id_persediaan_header, sum(kuantitas) as total_pengambilan FROM pengambilan
		GROUP BY id_persediaan_header
	) b on a.id_persediaan_header = b.id_persediaan_header) x
	WHERE id_item = $2
	GROUP BY id_item;
	if $3>stok then 
		return 'Stok yang tersedia tidak mencukupi';
	else
		INSERT INTO produksi_detail_bhn_baku(id_produksi_header, id_item, kuantitas, created_at, user_id_created)
		VALUES ($1, $2, $3, NOW(),$4) returning id_produksi_detail_bhn_baku INTO id_produksi_detail_bbb;
		qty_pengambilan = $3;
		for record_stok in select a.*,COALESCE(b.total_pengambilan,0) as total_pengambilan, a.kuantitas-COALESCE(b.total_pengambilan,0) as saldo_stok from persediaan a
			left join(
				SELECT id_persediaan_header, sum(kuantitas) as total_pengambilan FROM pengambilan
				GROUP BY id_persediaan_header
			) b on a.id_persediaan_header = b.id_persediaan_header
			WHERE id_item = $2 and a.kuantitas-COALESCE(b.total_pengambilan,0)>0 ORDER BY tgl_persediaan
		loop
			if qty_pengambilan>=record_stok.saldo_stok and qty_pengambilan>0 then 
				INSERT INTO pengambilan(user_id_created, tgl_pengambilan, keterangan, id_item, kuantitas, id_produksi_detail_bhn_baku, created_at, id_persediaan_header)
				VALUES ($4, tgl, 'Pengambilan bahan baku untuk produksi no ' || no_pro, $2, record_stok.saldo_stok, id_produksi_detail_bbb, now(), record_stok.id_persediaan_header);
				qty_pengambilan = qty_pengambilan-record_stok.saldo_stok;
			else 
				if qty_pengambilan<record_stok.saldo_stok and qty_pengambilan>0 then
					INSERT INTO pengambilan(user_id_created, tgl_pengambilan, keterangan, id_item, kuantitas, id_produksi_detail_bhn_baku, created_at, id_persediaan_header)
					VALUES ($4, tgl, 'Pengambilan bahan baku untuk produksi no ' || no_pro, $2, qty_pengambilan, id_produksi_detail_bbb, now(), record_stok.id_persediaan_header);
					qty_pengambilan = 0;
				end if;
			end if;
		end loop;
		return 'Data Berhasil disimpan';
	end if;
end;
$_$;


--
-- Name: pengambilan_produksi_bop(bigint, bigint, numeric, bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.pengambilan_produksi_bop(bigint, bigint, numeric, bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	--$1 : id_produksi_header
	--$2 : id_item
	--$3 : kuantitas
	--$4 : id_user
	
	stok numeric;
	record_stok record;
	id_produksi_dtl_bop bigint;
	qty_pengambilan numeric;
	tgl date;
	no_pro character varying;
begin
	select tgl_produksi, no_produksi INTO tgl,no_pro FROM produksi_header WHERE id_produksi_header = $1;
	--cek stok
	select sum(saldo_stok) INTO stok FROM 
	(select a.*,COALESCE(b.total_pengambilan,0) as total_pengambilan, a.kuantitas-COALESCE(b.total_pengambilan,0) as saldo_stok from persediaan a
	left join(
		SELECT id_persediaan_header, sum(kuantitas) as total_pengambilan FROM pengambilan
		GROUP BY id_persediaan_header
	) b on a.id_persediaan_header = b.id_persediaan_header) x
	WHERE id_item = $2
	GROUP BY id_item;
	if $3>stok then 
		return 'Stok yang tersedia tidak mencukupi';
	else
		INSERT INTO produksi_detail_bop(id_produksi_header, id_item, kuantitas, created_at, user_id_created)
		VALUES ($1, $2, $3, NOW(),$4) returning id_produksi_detail_bop INTO id_produksi_dtl_bop;
		qty_pengambilan = $3;
		for record_stok in select a.*,COALESCE(b.total_pengambilan,0) as total_pengambilan, a.kuantitas-COALESCE(b.total_pengambilan,0) as saldo_stok from persediaan a
			left join(
				SELECT id_persediaan_header, sum(kuantitas) as total_pengambilan FROM pengambilan
				GROUP BY id_persediaan_header
			) b on a.id_persediaan_header = b.id_persediaan_header
			WHERE id_item = $2 and a.kuantitas-COALESCE(b.total_pengambilan,0)>0 ORDER BY tgl_persediaan
		loop
			if qty_pengambilan>=record_stok.saldo_stok and qty_pengambilan>0 then 
				INSERT INTO pengambilan(user_id_created, tgl_pengambilan, keterangan, id_item, kuantitas, id_produksi_detail_bop, created_at, id_persediaan_header)
				VALUES ($4, tgl, 'Pengambilan bahan penolong untuk produksi no ' || no_pro, $2, record_stok.saldo_stok, id_produksi_dtl_bop, now(), record_stok.id_persediaan_header);
				qty_pengambilan = qty_pengambilan-record_stok.saldo_stok;
			else 
				if qty_pengambilan<record_stok.saldo_stok and qty_pengambilan>0 then
					INSERT INTO pengambilan(user_id_created, tgl_pengambilan, keterangan, id_item, kuantitas, id_produksi_detail_bop, created_at, id_persediaan_header)
					VALUES ($4, tgl, 'Pengambilan bahan penolong untuk produksi no ' || no_pro, $2, qty_pengambilan, id_produksi_dtl_bop, now(), record_stok.id_persediaan_heade);
					qty_pengambilan = 0;
				end if;
			end if;
		end loop;
		return 'Data Berhasil disimpan';
	end if;
end;
$_$;


--
-- Name: produksi_bom(date, bigint, numeric, text, bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.produksi_bom(date, bigint, numeric, text, bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	--$1 : tanggal produksi
	--$2 : id_item_output
	--$3 : kuantitas
	--$4 : keterangan
	--$5 : user_id
	bombbb record;
	bombtk record;
	bombop record;
	--
	stok numeric;
	record_stok record;
	id_produksi_dtl_bbb bigint;
	id_produksi_dtl_bop bigint;
	qty_pengambilan numeric;
	tgl date;
	no_pro character varying;
	id_pro bigint;
	err_stok integer;
	i integer;
begin
	err_stok=0;
	i=0;
	for bombbb in select * from bom_bbb where id_item=$2 loop
		--cek stok
		select sum(saldo_stok) INTO stok FROM 
		(select a.*,COALESCE(b.total_pengambilan,0) as total_pengambilan, a.kuantitas-COALESCE(b.total_pengambilan,0) as saldo_stok from persediaan a
		left join(
			SELECT id_persediaan_header, sum(kuantitas) as total_pengambilan FROM pengambilan
			GROUP BY id_persediaan_header
		) b on a.id_persediaan_header = b.id_persediaan_header) x
		WHERE id_item = bombbb.id_item_bbb
		GROUP BY id_item;
		if stok isnull then 
			err_stok = err_stok+1;
		end if;
		if stok<bombbb.kuantitas*$3 then
			err_stok = err_stok+1;
		end if;
		i=i+1;
	end loop;
	if err_stok>0 then
		return 'F|Stok bahan baku tidak mencukupi';
	end if;
	if i=0 then
		return 'F|Data B.O.M bahan baku dari barang ini belum diset';
	end if;
	err_stok=0;
	i=0;
	for bombop in select * from bom_bop where id_item=$2 loop
		--cek stok
		select sum(saldo_stok) INTO stok FROM 
		(select a.*,COALESCE(b.total_pengambilan,0) as total_pengambilan, a.kuantitas-COALESCE(b.total_pengambilan,0) as saldo_stok from persediaan a
		left join(
			SELECT id_persediaan_header, sum(kuantitas) as total_pengambilan FROM pengambilan
			GROUP BY id_persediaan_header
		) b on a.id_persediaan_header = b.id_persediaan_header) x
		WHERE id_item = bombop.id_item_bop
		GROUP BY id_item;
		if stok isnull then 
			err_stok = err_stok+1;
		end if;
		if stok< $3*(bombop.kuantitas/bombop.target_output::numeric)::numeric then
			err_stok=err_stok+1;
		end if;
		i=i+1;
	end loop;
	if err_stok>0 then
		return 'F|Stok bahan penolong tidak mencukupi';
	end if;
	if i=0 then
		return 'F|Data B.O.M bahan penolong dari barang ini belum diset';
	end if;
	select no_produksi($1) into no_pro;
	INSERT INTO produksi_header(no_produksi,tgl_produksi,status,keterangan,user_id_created,created_at)
	VALUES(no_pro,$1,'Pending', $4, $5, now()) RETURNING id_produksi_header into id_pro;
	INSERT INTO produksi_detail_output(id_produksi_header, id_item, kuantitas, created_at, user_id_created)
	VALUES(id_pro,$2,$3,now(),$5);
	for bombbb in select * from bom_bbb where id_item=$2 loop
		INSERT INTO produksi_detail_bhn_baku(id_produksi_header, id_item, kuantitas, created_at, user_id_created)
		VALUES (id_pro, bombbb.id_item_bbb, bombbb.kuantitas*$3, NOW(),$5) returning id_produksi_detail_bhn_baku INTO id_produksi_dtl_bbb ;
		qty_pengambilan = $3*bombbb.kuantitas;
		for record_stok in select a.*,COALESCE(b.total_pengambilan,0) as total_pengambilan, a.kuantitas-COALESCE(b.total_pengambilan,0) as saldo_stok from persediaan a
			left join(
				SELECT id_persediaan_header, sum(kuantitas) as total_pengambilan FROM pengambilan
				GROUP BY id_persediaan_header
			) b on a.id_persediaan_header = b.id_persediaan_header
			WHERE id_item = bombbb.id_item_bbb 
			and a.kuantitas-COALESCE(b.total_pengambilan,0)>0 
			ORDER BY tgl_persediaan
		loop
			if qty_pengambilan>=record_stok.saldo_stok and qty_pengambilan>0 then 
				INSERT INTO pengambilan(user_id_created, tgl_pengambilan, keterangan, id_item, kuantitas, id_produksi_detail_bhn_baku, created_at, id_persediaan_header)
				VALUES ($5, $1, 'Pengambilan bahan baku untuk produksi no ' || no_pro, bombbb.id_item_bbb, record_stok.saldo_stok, id_produksi_dtl_bbb, now(), record_stok.id_persediaan_header);
				qty_pengambilan = qty_pengambilan-record_stok.saldo_stok;
			else 
				if qty_pengambilan<record_stok.saldo_stok and qty_pengambilan>0 then
					INSERT INTO pengambilan(user_id_created, tgl_pengambilan, keterangan, id_item, kuantitas, id_produksi_detail_bhn_baku, created_at, id_persediaan_header)
					VALUES ($5, $1, 'Pengambilan bahan baku untuk produksi no ' || no_pro, bombbb.id_item_bbb, qty_pengambilan, id_produksi_dtl_bbb, now(), record_stok.id_persediaan_header);
					qty_pengambilan = 0;
				end if;
			end if;
		end loop;
	end loop;
	--
	for bombop in select * from bom_bop where id_item=$2 loop
		INSERT INTO produksi_detail_bop(id_produksi_header, id_item, kuantitas, created_at, user_id_created)
		VALUES (id_pro, bombop.id_item_bop, bombop.kuantitas*$3/bombop.target_output::numeric, NOW(),$5) returning id_produksi_detail_bop INTO id_produksi_dtl_bop ;
		qty_pengambilan = $3*bombop.kuantitas/bombop.target_output::numeric;
		for record_stok in select a.*,COALESCE(b.total_pengambilan,0) as total_pengambilan, a.kuantitas-COALESCE(b.total_pengambilan,0) as saldo_stok from persediaan a
			left join(
				SELECT id_persediaan_header, sum(kuantitas) as total_pengambilan FROM pengambilan
				GROUP BY id_persediaan_header
			) b on a.id_persediaan_header = b.id_persediaan_header
			WHERE id_item = bombop.id_item_bop 
			and a.kuantitas-COALESCE(b.total_pengambilan,0)>0 
			ORDER BY tgl_persediaan
		loop
			if qty_pengambilan>=record_stok.saldo_stok and qty_pengambilan>0 then 
				INSERT INTO pengambilan(user_id_created, tgl_pengambilan, keterangan, id_item, kuantitas, id_produksi_detail_bop, created_at, id_persediaan_header)
				VALUES ($5, $1, 'Pengambilan bahan penolong untuk produksi no ' || no_pro, bombop.id_item_bop, record_stok.saldo_stok, id_produksi_dtl_bop, now(), record_stok.id_persediaan_header);
				qty_pengambilan = qty_pengambilan-record_stok.saldo_stok;
			else 
				if qty_pengambilan<record_stok.saldo_stok and qty_pengambilan>0 then
					INSERT INTO pengambilan(user_id_created, tgl_pengambilan, keterangan, id_item, kuantitas, id_produksi_detail_bop, created_at, id_persediaan_header)
					VALUES ($5, $1, 'Pengambilan bahan penolong untuk produksi no ' || no_pro, bombop.id_item_bop, qty_pengambilan, id_produksi_dtl_bop, now(), record_stok.id_persediaan_header);
					qty_pengambilan = 0;
				end if;
			end if;
		end loop;
	end loop;
	for bombtk in select * from bom_btk where id_item=$2 loop
		INSERT INTO produksi_detail_tenaga_kerja(id_produksi_header, id_pekerja, biaya_tenaga_kerja,created_at, user_id_created)
		VALUES (id_pro, bombtk.id_pekerja, bombtk.nominal*$3, now(), $5);
	end loop;
	return 'T|'||id_pro::text;
end;
$_$;


--
-- Name: produksi_output(bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.produksi_output(bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	total_bbb numeric;
	total_btk numeric;
	total_bop numeric;
	record_bbb record;
	record_btk record;
	record_bop record;
	n_qty_output numeric;
	hpp_total numeric;
	hpp_satuan numeric;
	user_id bigint;
	tgl date;
	nomor text;
	id_item_output bigint;
	id_output bigint;
	record_output record;
begin
	SELECT coalesce(sum(kuantitas), 0) into n_qty_output
	FROM produksi_detail_output where id_produksi_header = $1;
	if n_qty_output = 0 then 
		return 'produksi output belum di input';
	else
		--menghitung bbb--
		total_bbb = 0;
		for record_bbb in select sum(a.kuantitas*b.harga_satuan)as nominal_bbb from pengambilan a
			left join persediaan b on a.id_persediaan_header = b.id_persediaan_header
			where id_produksi_detail_bhn_baku in (select id_produksi_detail_bhn_baku from produksi_detail_bhn_baku where id_produksi_header = $1)
		loop
			total_bbb = total_bbb + COALESCE(record_bbb.nominal_bbb, 0.00);
		end loop;
		--menghitung BOP--
		total_bop = 0;
		for record_bop in select sum(a.kuantitas*b.harga_satuan)as nominal_bop from pengambilan a
			left join persediaan b on a.id_persediaan_header = b.id_persediaan_header
			where id_produksi_detail_bop in (select id_produksi_detail_bop from produksi_detail_bop where id_produksi_header = $1)
		loop
			total_bop = total_bop + COALESCE(record_bop.nominal_bop, 0.00);
		end loop;
		--menghitung BTK--
		total_btk = 0;
		for record_btk in select sum(a.biaya_tenaga_kerja)as nominal_btk from produksi_detail_tenaga_kerja a
			where id_produksi_header = $1
		loop
			total_btk = total_btk + COALESCE(record_btk.nominal_btk, 0.00);
		end loop;
		hpp_total = total_bbb + total_bop + total_btk;
		hpp_satuan = hpp_total / n_qty_output;
		for record_output in select * from produksi_detail_output a
			left join produksi_header b on a.id_produksi_header = b.id_produksi_header
			where a.id_produksi_header = $1
		loop		
			insert into persediaan(user_id_created, tgl_persediaan, keterangan, id_item, kuantitas, harga_satuan, created_at, id_produksi_detail_output)
			values(record_output.user_id_created, record_output.tgl_produksi, 'hasil output produksi no '||record_output.no_produksi, record_output.id_item, record_output.kuantitas, hpp_satuan, now(), record_output.id_produksi_detail_output);
		end loop;
		update produksi_header set status = 'done',tgl_selesai=now()::date where id_produksi_header = $1;
		return 'data berhasil disimpan';
		
	end if;
	
	
end;
$_$;


--
-- Name: saldo_akun(date, bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.saldo_akun(date, bigint) RETURNS TABLE(kode_akun character varying, nama_akun character varying, is_group boolean, saldo numeric)
    LANGUAGE sql
    AS $_$
select  a.kode_akun, a.nama_akun, b.is_group,
case
	when b.posisi = 'D' then coalesce (c.saldo, 0.00)
	else coalesce(-1 * c.saldo)
end as saldo from akun a 
left join jenis_akun b on a.id_jenis_akun = b.id_jenis_akun
left join (
	select jd.id_akun, sum (jd.debet - jd.kredit) as saldo from jurnal_detail as jd 
	left join jurnal_header	jh on jd.id_jurnal_header = jh.id_jurnal_header
	where jh.tgl_jurnal <= $1 and jh.tgl_jurnal >= to_date($1::text, 'YYYY-MM' )
	group by jd.id_akun
) c on a.id_akun = c.id_akun 
where a.id_akun = $2
$_$;


--
-- Name: saldo_awal(bigint, numeric, bigint); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.saldo_awal(bigint, numeric, bigint) RETURNS character varying
    LANGUAGE plpgsql
    AS $_$
DECLARE
	id_akun_saldo_awal bigint;
	pos character varying;
	id_jurnal bigint;
begin
	select id_akun into id_akun_saldo_awal from akun_default where id_akun_default = 'saldo awal';
	if id_akun_saldo_awal isnull then
		return 'akun default saldo awal belum di set';
	else
		if id_akun_saldo_awal = $1 then
			return 'akun saldo awal tidak boleh di ubah';
		else
			if $2 = 0 then
				return 'saldo awal tidak boleh 0';
			else
				delete from jurnal_header where jenis_transaksi = 'saldo awal' and id_transaksi = $1;
				insert into jurnal_header(created_at, user_id_created, no_jurnal, tgl_jurnal, keterangan, id_transaksi, jenis_transaksi)
				values (now(), $3, 'JSA'||$1::text, '2024-01-01', 'Saldo Awal', $1, 'saldo awal') returning id_jurnal_header into id_jurnal;
				select posisi into pos from akun a left join jenis_akun b on a.id_jenis_akun = b.id_jenis_akun where a.id_akun = $1;
				if pos = 'D' then
					insert into jurnal_detail(created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
					values (now(), $3, id_jurnal, $1, $2, 0);
					insert into jurnal_detail(created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
					values (now(), $3, id_jurnal, id_akun_saldo_awal, 0, $2);
				else
					insert into jurnal_detail(created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
					values (now(), $3, id_jurnal, id_akun_saldo_awal, $2, 0);
					insert into jurnal_detail(created_at, user_id_created, id_jurnal_header, id_akun, debet, kredit)
					values (now(), $3, id_jurnal, $1, 0, $2);
				end if;
				return 'berhasil';
			end if;
		end if;
	end if;
end;
$_$;


SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: akun; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.akun (
    id_akun bigint NOT NULL,
    kode_akun character varying(100) NOT NULL,
    nama_akun character varying(100) NOT NULL,
    created_at timestamp(0) without time zone NOT NULL,
    updated_at timestamp(0) without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_jenis_akun bigint NOT NULL
);


--
-- Name: akun_default; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.akun_default (
    id_akun_default character varying NOT NULL,
    created_at timestamp without time zone DEFAULT now() NOT NULL,
    updated_at timestamp without time zone DEFAULT now() NOT NULL,
    id_akun bigint,
    keterangan text NOT NULL,
    user_id_created bigint NOT NULL,
    user_id_updated bigint
);


--
-- Name: akun_id_akun_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.akun_id_akun_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: akun_id_akun_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.akun_id_akun_seq OWNED BY public.akun.id_akun;


--
-- Name: aset; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.aset (
    id_aset bigint NOT NULL,
    nama_aset character varying(100) NOT NULL,
    id_kategori_aset bigint NOT NULL,
    kode_aset character varying(100) NOT NULL,
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_akun_aktiva_tetap bigint NOT NULL,
    id_akun_beban_penyusutan bigint NOT NULL,
    id_akun_akumulasi_penyusutan bigint NOT NULL,
    tingkat_penyusutan bigint DEFAULT 10 NOT NULL
);


--
-- Name: aset_id_aset_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.aset_id_aset_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: aset_id_aset_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.aset_id_aset_seq OWNED BY public.aset.id_aset;


--
-- Name: biaya; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.biaya (
    id_biaya bigint NOT NULL,
    nama_biaya character varying(100) NOT NULL,
    created_at timestamp(0) without time zone NOT NULL,
    updated_at timestamp(0) without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_akun_biaya bigint
);


--
-- Name: biaya_id_biaya_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.biaya_id_biaya_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: biaya_id_biaya_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.biaya_id_biaya_seq OWNED BY public.biaya.id_biaya;


--
-- Name: bom_bbb; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.bom_bbb (
    id_bom_bbb bigint NOT NULL,
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_item bigint NOT NULL,
    kuantitas numeric NOT NULL,
    id_item_satuan bigint,
    id_item_bbb bigint NOT NULL
);


--
-- Name: bom_bbb_id_bom_bbb_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.bom_bbb_id_bom_bbb_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: bom_bbb_id_bom_bbb_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.bom_bbb_id_bom_bbb_seq OWNED BY public.bom_bbb.id_bom_bbb;


--
-- Name: bom_bop; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.bom_bop (
    id_bom_bop bigint NOT NULL,
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_item bigint NOT NULL,
    kuantitas numeric NOT NULL,
    id_item_satuan bigint,
    target_output integer NOT NULL,
    id_item_bop bigint NOT NULL
);


--
-- Name: bom_bop_id_bom_bop_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.bom_bop_id_bom_bop_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: bom_bop_id_bom_bop_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.bom_bop_id_bom_bop_seq OWNED BY public.bom_bop.id_bom_bop;


--
-- Name: bom_btk; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.bom_btk (
    id_bom_btk bigint NOT NULL,
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_item bigint NOT NULL,
    id_pekerja bigint NOT NULL,
    nominal numeric
);


--
-- Name: bom_btk_id_bom_btk_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.bom_btk_id_bom_btk_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: bom_btk_id_bom_btk_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.bom_btk_id_bom_btk_seq OWNED BY public.bom_btk.id_bom_btk;


--
-- Name: depresiasi_aset; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.depresiasi_aset (
    id_depresiasi_aset bigint NOT NULL,
    no_depresiasi_aset character varying NOT NULL,
    tgl_depresiasi_aset date NOT NULL,
    id_inventaris bigint NOT NULL,
    nominal_depresiasi numeric NOT NULL,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone,
    kuantitas numeric NOT NULL
);


--
-- Name: depresiasi_aset_id_depresiasi_aset_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.depresiasi_aset_id_depresiasi_aset_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: depresiasi_aset_id_depresiasi_aset_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.depresiasi_aset_id_depresiasi_aset_seq OWNED BY public.depresiasi_aset.id_depresiasi_aset;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(191) NOT NULL,
    connection text NOT NULL,
    queue text NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: inventaris; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.inventaris (
    id_inventaris bigint NOT NULL,
    tgl_perolehan_inventaris date NOT NULL,
    keterangan text NOT NULL,
    id_aset bigint NOT NULL,
    kuantitas numeric NOT NULL,
    harga_perolehan numeric NOT NULL,
    id_perolehan_aset_detail bigint NOT NULL,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone,
    nilai_residu numeric DEFAULT 0 NOT NULL,
    kode_inventaris character varying DEFAULT '-'::character varying NOT NULL
);


--
-- Name: inventaris_id_inventaris_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.inventaris_id_inventaris_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: inventaris_id_inventaris_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.inventaris_id_inventaris_seq OWNED BY public.inventaris.id_inventaris;


--
-- Name: item; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.item (
    id_item bigint NOT NULL,
    nama_item character varying(100) NOT NULL,
    satuan character varying(50),
    jenis_item character varying(100),
    created_at timestamp(0) without time zone NOT NULL,
    updated_at timestamp(0) without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_akun_persediaan bigint,
    id_akun_persediaan_dalam_perjalanan bigint,
    id_akun_hpp bigint,
    id_akun_penjualan bigint,
    kode_item character varying
);


--
-- Name: item_id_item_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.item_id_item_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: item_id_item_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.item_id_item_seq OWNED BY public.item.id_item;


--
-- Name: item_satuan; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.item_satuan (
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_item_satuan bigint NOT NULL,
    id_item bigint NOT NULL,
    satuan character varying NOT NULL,
    konversi numeric NOT NULL,
    operator character varying NOT NULL
);


--
-- Name: item_satuan_id_item_satuan_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.item_satuan_id_item_satuan_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: item_satuan_id_item_satuan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.item_satuan_id_item_satuan_seq OWNED BY public.item_satuan.id_item_satuan;


--
-- Name: jenis_akun; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jenis_akun (
    id_jenis_akun bigint NOT NULL,
    nama_jenis_akun character varying(100) NOT NULL,
    created_at timestamp(0) without time zone NOT NULL,
    updated_at timestamp(0) without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    is_group boolean NOT NULL,
    kode_tipe_akun character varying(191) NOT NULL,
    posisi character varying(191) NOT NULL
);


--
-- Name: jenis_akun_id_jenis_akun_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jenis_akun_id_jenis_akun_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jenis_akun_id_jenis_akun_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jenis_akun_id_jenis_akun_seq OWNED BY public.jenis_akun.id_jenis_akun;


--
-- Name: jurnal_detail; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jurnal_detail (
    id_jurnal_detail bigint NOT NULL,
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_jurnal_header bigint NOT NULL,
    id_akun bigint NOT NULL,
    debet numeric NOT NULL,
    kredit numeric NOT NULL
);


--
-- Name: jurnal_detail_id_jurnal_detail_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jurnal_detail_id_jurnal_detail_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jurnal_detail_id_jurnal_detail_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jurnal_detail_id_jurnal_detail_seq OWNED BY public.jurnal_detail.id_jurnal_detail;


--
-- Name: jurnal_header; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jurnal_header (
    id_jurnal_header bigint NOT NULL,
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    no_jurnal character varying NOT NULL,
    tgl_jurnal date NOT NULL,
    keterangan text NOT NULL,
    id_transaksi bigint,
    jenis_transaksi character varying NOT NULL
);


--
-- Name: jurnal_header_id_jurnal_header_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jurnal_header_id_jurnal_header_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jurnal_header_id_jurnal_header_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jurnal_header_id_jurnal_header_seq OWNED BY public.jurnal_header.id_jurnal_header;


--
-- Name: kas; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.kas (
    id_kas bigint NOT NULL,
    nama_kas character varying(100) NOT NULL,
    created_at timestamp(0) without time zone NOT NULL,
    updated_at timestamp(0) without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_akun_kas bigint
);


--
-- Name: kas_id_kas_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.kas_id_kas_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: kas_id_kas_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.kas_id_kas_seq OWNED BY public.kas.id_kas;


--
-- Name: kategori_aset; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.kategori_aset (
    id_kategori_aset bigint NOT NULL,
    nama_kategori_aset character varying(100) NOT NULL,
    umur_ekonomis numeric NOT NULL,
    metode_penyusutan character varying(100) NOT NULL,
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint
);


--
-- Name: kategori_aset_id_kategori_aset_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.kategori_aset_id_kategori_aset_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: kategori_aset_id_kategori_aset_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.kategori_aset_id_kategori_aset_seq OWNED BY public.kategori_aset.id_kategori_aset;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(191) NOT NULL,
    batch integer NOT NULL
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.password_reset_tokens (
    email character varying(191) NOT NULL,
    token character varying(191) NOT NULL,
    created_at timestamp(0) without time zone
);


--
-- Name: pekerja; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pekerja (
    id_pekerja bigint NOT NULL,
    nama_pekerja character varying(100) NOT NULL,
    alamat_pekerja text,
    no_telp_pekerja character varying(50),
    created_at timestamp(0) without time zone NOT NULL,
    updated_at timestamp(0) without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_akun_biaya_upah bigint,
    id_akun_utang_upah bigint
);


--
-- Name: pekerja_id_pekerja_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pekerja_id_pekerja_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pekerja_id_pekerja_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pekerja_id_pekerja_seq OWNED BY public.pekerja.id_pekerja;


--
-- Name: pelanggan; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pelanggan (
    id_pelanggan bigint NOT NULL,
    nama_pelanggan character varying(100) NOT NULL,
    alamat_pelanggan text NOT NULL,
    no_telp_pelanggan character varying(50),
    created_at timestamp(0) without time zone NOT NULL,
    updated_at timestamp(0) without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_akun_piutang bigint,
    kode_pelanggan character varying NOT NULL
);


--
-- Name: pelanggan_id_pelanggan_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pelanggan_id_pelanggan_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pelanggan_id_pelanggan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pelanggan_id_pelanggan_seq OWNED BY public.pelanggan.id_pelanggan;


--
-- Name: pelepasan_aset; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pelepasan_aset (
    id_pelepasan_aset bigint NOT NULL,
    no_pelepasan_aset character varying(100) NOT NULL,
    tgl_pelepasan_aset date NOT NULL,
    id_inventaris bigint NOT NULL,
    id_kas bigint,
    nominal_pelepasan numeric DEFAULT 0 NOT NULL,
    kuantitas_pelepasan_aset numeric DEFAULT 1 NOT NULL,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone,
    kategori_pelepasan character varying NOT NULL
);


--
-- Name: pelepasan_aset_id_pelepasan_aset_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pelepasan_aset_id_pelepasan_aset_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pelepasan_aset_id_pelepasan_aset_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pelepasan_aset_id_pelepasan_aset_seq OWNED BY public.pelepasan_aset.id_pelepasan_aset;


--
-- Name: pelunasan_aset; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pelunasan_aset (
    id_pelunasan_aset bigint NOT NULL,
    no_pelunasan_aset character varying(100) NOT NULL,
    tgl_pelunasan_aset date NOT NULL,
    id_perolehan_aset bigint NOT NULL,
    id_kas bigint NOT NULL,
    nominal_pelunasan numeric NOT NULL,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone
);


--
-- Name: pelunasan_aset_id_pelunasan_aset_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pelunasan_aset_id_pelunasan_aset_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pelunasan_aset_id_pelunasan_aset_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pelunasan_aset_id_pelunasan_aset_seq OWNED BY public.pelunasan_aset.id_pelunasan_aset;


--
-- Name: pelunasan_kredit; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pelunasan_kredit (
    id_pelunasan_kredit bigint NOT NULL,
    no_pelunasan_kredit character varying(191) NOT NULL,
    tgl_pelunasan date NOT NULL,
    keterangan text NOT NULL,
    id_pengiriman_header bigint NOT NULL,
    id_kas bigint NOT NULL,
    nominal numeric(10,2) NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint
);


--
-- Name: pelunasan_kredit_id_pelunasan_kredit_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pelunasan_kredit_id_pelunasan_kredit_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pelunasan_kredit_id_pelunasan_kredit_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pelunasan_kredit_id_pelunasan_kredit_seq OWNED BY public.pelunasan_kredit.id_pelunasan_kredit;


--
-- Name: pelunasan_pembelian; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pelunasan_pembelian (
    id_pelunasan bigint NOT NULL,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    no_pelunasan character varying(191) NOT NULL,
    id_penerimaan_header bigint,
    id_kas bigint,
    nominal_pembayaran double precision NOT NULL,
    keterangan text NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    tgl_pelunasan date NOT NULL
);


--
-- Name: pelunasan_pembelian_id_pelunasan_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pelunasan_pembelian_id_pelunasan_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pelunasan_pembelian_id_pelunasan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pelunasan_pembelian_id_pelunasan_seq OWNED BY public.pelunasan_pembelian.id_pelunasan;


--
-- Name: pembayaran_upah; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pembayaran_upah (
    id_pembayaran_upah bigint NOT NULL,
    no_pembayaran character varying(191) NOT NULL,
    tgl_pembayaran date NOT NULL,
    id_produksi_detail_tenaga_kerja bigint NOT NULL,
    nominal numeric(10,2) NOT NULL,
    id_kas bigint NOT NULL,
    keterangan text NOT NULL,
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint
);


--
-- Name: pembayaran_upah_id_pembayaran_upah_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pembayaran_upah_id_pembayaran_upah_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pembayaran_upah_id_pembayaran_upah_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pembayaran_upah_id_pembayaran_upah_seq OWNED BY public.pembayaran_upah.id_pembayaran_upah;


--
-- Name: pembelian_tunai_detail; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pembelian_tunai_detail (
    id_pembelian_tunai_detail bigint NOT NULL,
    created_at timestamp without time zone DEFAULT now() NOT NULL,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_pembelian_tunai_header bigint NOT NULL,
    id_item bigint NOT NULL,
    kuantitas double precision NOT NULL,
    base_price double precision NOT NULL,
    ppn double precision NOT NULL,
    id_item_satuan bigint
);


--
-- Name: pembelian_tunai_detail_id_pembelian_tunai_detail_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pembelian_tunai_detail_id_pembelian_tunai_detail_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pembelian_tunai_detail_id_pembelian_tunai_detail_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pembelian_tunai_detail_id_pembelian_tunai_detail_seq OWNED BY public.pembelian_tunai_detail.id_pembelian_tunai_detail;


--
-- Name: pembelian_tunai_header; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pembelian_tunai_header (
    id_pembelian_tunai_header bigint NOT NULL,
    created_at timestamp without time zone DEFAULT now() NOT NULL,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    no_pembelian_tunai character varying NOT NULL,
    tanggal_pembelian_tunai date NOT NULL,
    keterangan text NOT NULL,
    id_supplier bigint NOT NULL,
    id_kas bigint NOT NULL,
    no_faktur_pembelian_tunai character varying
);


--
-- Name: pembelian_tunai_header_id_pembelian_tunai_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pembelian_tunai_header_id_pembelian_tunai_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pembelian_tunai_header_id_pembelian_tunai_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pembelian_tunai_header_id_pembelian_tunai_seq OWNED BY public.pembelian_tunai_header.id_pembelian_tunai_header;


--
-- Name: pemesanan_detail; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pemesanan_detail (
    id_pemesanan_detail bigint NOT NULL,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_pemesanan_header bigint,
    id_item bigint,
    kuantitas double precision NOT NULL,
    base_price double precision NOT NULL,
    ppn double precision NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    id_item_satuan bigint
);


--
-- Name: pemesanan_detail_id_pemesanan_detail_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pemesanan_detail_id_pemesanan_detail_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pemesanan_detail_id_pemesanan_detail_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pemesanan_detail_id_pemesanan_detail_seq OWNED BY public.pemesanan_detail.id_pemesanan_detail;


--
-- Name: pemesanan_header; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pemesanan_header (
    id_pemesanan_header bigint NOT NULL,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    no_pemesanan character varying(191) NOT NULL,
    tgl_pemesanan date NOT NULL,
    keterangan text NOT NULL,
    id_supplier bigint,
    status character varying(191) NOT NULL,
    tgl_jatuh_tempo date NOT NULL,
    alamat_pengiriman character varying(191) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    id_kas bigint NOT NULL,
    nominal_uang_muka numeric NOT NULL
);


--
-- Name: pemesanan_header_id_pemesanan_header_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pemesanan_header_id_pemesanan_header_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pemesanan_header_id_pemesanan_header_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pemesanan_header_id_pemesanan_header_seq OWNED BY public.pemesanan_header.id_pemesanan_header;


--
-- Name: pemesanan_penjualan_detail; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pemesanan_penjualan_detail (
    id_pemesanan_penjualan_detail bigint CONSTRAINT pemesanan_penjualan_detail_id_pemesanan_penjualan_deta_not_null NOT NULL,
    id_pemesanan_penjualan_header bigint CONSTRAINT pemesanan_penjualan_detail_id_pemesanan_penjualan_head_not_null NOT NULL,
    id_item bigint NOT NULL,
    kuantitas numeric(10,2) NOT NULL,
    harga_satuan numeric(10,2) NOT NULL,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    created_at timestamp without time zone,
    updated_at timestamp without time zone
);


--
-- Name: pemesanan_penjualan_detail_id_pemesanan_penjualan_detail_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pemesanan_penjualan_detail_id_pemesanan_penjualan_detail_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pemesanan_penjualan_detail_id_pemesanan_penjualan_detail_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pemesanan_penjualan_detail_id_pemesanan_penjualan_detail_seq OWNED BY public.pemesanan_penjualan_detail.id_pemesanan_penjualan_detail;


--
-- Name: pemesanan_penjualan_header; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pemesanan_penjualan_header (
    id_pemesanan_penjualan_header bigint CONSTRAINT pemesanan_penjualan_header_id_pemesanan_penjualan_head_not_null NOT NULL,
    no_pemesanan_penjualan_header character varying(191) CONSTRAINT pemesanan_penjualan_header_no_pemesanan_penjualan_head_not_null NOT NULL,
    tgl_pemesanan date NOT NULL,
    keterangan text NOT NULL,
    id_pelanggan bigint NOT NULL,
    status character varying(20) NOT NULL,
    tgl_jatuh_tempo date NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated timestamp without time zone
);


--
-- Name: pemesanan_penjualan_header_id_pemesanan_penjualan_header_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pemesanan_penjualan_header_id_pemesanan_penjualan_header_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pemesanan_penjualan_header_id_pemesanan_penjualan_header_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pemesanan_penjualan_header_id_pemesanan_penjualan_header_seq OWNED BY public.pemesanan_penjualan_header.id_pemesanan_penjualan_header;


--
-- Name: penerimaan_detail; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.penerimaan_detail (
    id_penerimaan_detail bigint NOT NULL,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_penerimaan_header bigint,
    id_item bigint,
    kuantitas double precision NOT NULL,
    base_price double precision NOT NULL,
    ppn double precision NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    id_item_satuan bigint
);


--
-- Name: penerimaan_detail_id_penerimaan_detail_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.penerimaan_detail_id_penerimaan_detail_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: penerimaan_detail_id_penerimaan_detail_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.penerimaan_detail_id_penerimaan_detail_seq OWNED BY public.penerimaan_detail.id_penerimaan_detail;


--
-- Name: penerimaan_header; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.penerimaan_header (
    id_penerimaan_header bigint NOT NULL,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    no_penerimaan character varying(191) NOT NULL,
    tgl_penerimaan date NOT NULL,
    keterangan text NOT NULL,
    id_pemesanan_header bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    no_faktur_pembelian character varying
);


--
-- Name: penerimaan_header_id_penerimaan_header_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.penerimaan_header_id_penerimaan_header_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: penerimaan_header_id_penerimaan_header_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.penerimaan_header_id_penerimaan_header_seq OWNED BY public.penerimaan_header.id_penerimaan_header;


--
-- Name: pengambilan; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pengambilan (
    id_pengambilan bigint NOT NULL,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    tgl_pengambilan date NOT NULL,
    keterangan text NOT NULL,
    id_item bigint,
    kuantitas double precision NOT NULL,
    id_produksi_detail_bhn_baku bigint,
    id_penjualan_tunai_detail bigint,
    id_pengiriman_detail bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    id_persediaan_header bigint,
    id_produksi_detail_bop bigint
);


--
-- Name: pengambilan_id_pengambilan_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pengambilan_id_pengambilan_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pengambilan_id_pengambilan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pengambilan_id_pengambilan_seq OWNED BY public.pengambilan.id_pengambilan;


--
-- Name: pengeluaran_aset; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pengeluaran_aset (
    id_pengeluaran_aset bigint NOT NULL,
    tgl_pengeluaran_aset date NOT NULL,
    id_inventaris bigint NOT NULL,
    kuantitas_pengeluaran numeric NOT NULL,
    id_pelepasan_aset bigint NOT NULL,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone
);


--
-- Name: pengeluaran_aset_id_pengeluaran_aset_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pengeluaran_aset_id_pengeluaran_aset_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pengeluaran_aset_id_pengeluaran_aset_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pengeluaran_aset_id_pengeluaran_aset_seq OWNED BY public.pengeluaran_aset.id_pengeluaran_aset;


--
-- Name: pengeluaran_biaya; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pengeluaran_biaya (
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_pengeluaran_biaya bigint NOT NULL,
    no_pengeluaran_biaya character varying NOT NULL,
    tgl_pengeluaran_biaya date NOT NULL,
    keterangan text NOT NULL,
    id_kas bigint NOT NULL,
    id_biaya bigint NOT NULL,
    nominal numeric NOT NULL
);


--
-- Name: pengeluaran_biaya_id_pengeluaran_biaya_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pengeluaran_biaya_id_pengeluaran_biaya_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pengeluaran_biaya_id_pengeluaran_biaya_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pengeluaran_biaya_id_pengeluaran_biaya_seq OWNED BY public.pengeluaran_biaya.id_pengeluaran_biaya;


--
-- Name: pengiriman_detail; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pengiriman_detail (
    id_pengiriman_detail bigint NOT NULL,
    id_pengiriman_header bigint NOT NULL,
    id_item bigint NOT NULL,
    kuantitas numeric(10,2) NOT NULL,
    harga_satuan numeric(10,2) NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint
);


--
-- Name: pengiriman_detail_id_pengiriman_detail_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pengiriman_detail_id_pengiriman_detail_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pengiriman_detail_id_pengiriman_detail_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pengiriman_detail_id_pengiriman_detail_seq OWNED BY public.pengiriman_detail.id_pengiriman_detail;


--
-- Name: pengiriman_header; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pengiriman_header (
    id_pengiriman_header bigint NOT NULL,
    no_pengiriman character varying(191) NOT NULL,
    tgl_pengiriman date NOT NULL,
    keterangan text NOT NULL,
    id_pemesanan_penjualan_header bigint NOT NULL,
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    no_invoice character varying
);


--
-- Name: pengiriman_header_id_pengiriman_header_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pengiriman_header_id_pengiriman_header_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pengiriman_header_id_pengiriman_header_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pengiriman_header_id_pengiriman_header_seq OWNED BY public.pengiriman_header.id_pengiriman_header;


--
-- Name: penjualan_tunai_detail; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.penjualan_tunai_detail (
    id_penjualan_tunai_detail bigint NOT NULL,
    id_penjualan_tunai_header bigint NOT NULL,
    id_item bigint NOT NULL,
    kuantitas numeric(10,2) NOT NULL,
    harga_jual numeric(10,2) NOT NULL,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    created_at timestamp without time zone,
    updated_at timestamp without time zone
);


--
-- Name: penjualan_tunai_detail_id_penjualan_tunai_detail_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.penjualan_tunai_detail_id_penjualan_tunai_detail_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: penjualan_tunai_detail_id_penjualan_tunai_detail_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.penjualan_tunai_detail_id_penjualan_tunai_detail_seq OWNED BY public.penjualan_tunai_detail.id_penjualan_tunai_detail;


--
-- Name: penjualan_tunai_header; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.penjualan_tunai_header (
    id_penjualan_tunai_header bigint NOT NULL,
    no_penjualan_header character varying(191) NOT NULL,
    tgl_penjualan date NOT NULL,
    keterangan text NOT NULL,
    id_pelanggan bigint NOT NULL,
    id_kas bigint NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint
);


--
-- Name: penjualan_tunai_header_id_penjualan_tunai_header_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.penjualan_tunai_header_id_penjualan_tunai_header_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: penjualan_tunai_header_id_penjualan_tunai_header_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.penjualan_tunai_header_id_penjualan_tunai_header_seq OWNED BY public.penjualan_tunai_header.id_penjualan_tunai_header;


--
-- Name: perolehan_aset_detail; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.perolehan_aset_detail (
    id_perolehan_aset_detail bigint NOT NULL,
    id_perolehan_aset_header bigint NOT NULL,
    id_aset bigint NOT NULL,
    kuantitas numeric NOT NULL,
    harga_perolehan numeric NOT NULL,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone,
    satuan character varying NOT NULL
);


--
-- Name: perolehan_aset_detail_id_perolehan_aset_detail_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.perolehan_aset_detail_id_perolehan_aset_detail_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: perolehan_aset_detail_id_perolehan_aset_detail_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.perolehan_aset_detail_id_perolehan_aset_detail_seq OWNED BY public.perolehan_aset_detail.id_perolehan_aset_detail;


--
-- Name: perolehan_aset_header; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.perolehan_aset_header (
    id_perolehan_aset_header bigint NOT NULL,
    no_perolehan_aset character varying NOT NULL,
    tgl_perolehan_aset date NOT NULL,
    keterangan text NOT NULL,
    id_kas bigint NOT NULL,
    nominal_kas numeric NOT NULL,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    created_at timestamp without time zone NOT NULL,
    updated_at timestamp without time zone,
    id_vendor bigint NOT NULL
);


--
-- Name: perolehan_aset_header_id_perolehan_aset_header_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.perolehan_aset_header_id_perolehan_aset_header_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: perolehan_aset_header_id_perolehan_aset_header_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.perolehan_aset_header_id_perolehan_aset_header_seq OWNED BY public.perolehan_aset_header.id_perolehan_aset_header;


--
-- Name: persediaan; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.persediaan (
    id_persediaan_header bigint NOT NULL,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    tgl_persediaan date NOT NULL,
    keterangan text NOT NULL,
    id_item bigint,
    kuantitas double precision NOT NULL,
    harga_satuan double precision NOT NULL,
    id_penerimaan_detail bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    id_produksi_detail_output bigint,
    id_pembelian_tunai_detail bigint
);


--
-- Name: persediaan_id_persediaan_header_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.persediaan_id_persediaan_header_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: persediaan_id_persediaan_header_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.persediaan_id_persediaan_header_seq OWNED BY public.persediaan.id_persediaan_header;


--
-- Name: personal_access_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.personal_access_tokens (
    id bigint NOT NULL,
    tokenable_type character varying(191) NOT NULL,
    tokenable_id bigint NOT NULL,
    name character varying(191) NOT NULL,
    token character varying(64) NOT NULL,
    abilities text,
    last_used_at timestamp(0) without time zone,
    expires_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.personal_access_tokens_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.personal_access_tokens_id_seq OWNED BY public.personal_access_tokens.id;


--
-- Name: produksi_detail_bhn_baku; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.produksi_detail_bhn_baku (
    id_produksi_detail_bhn_baku bigint NOT NULL,
    id_produksi_header bigint NOT NULL,
    id_item bigint NOT NULL,
    kuantitas numeric(10,2) NOT NULL,
    created_at timestamp(0) without time zone NOT NULL,
    updated_at timestamp(0) without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint
);


--
-- Name: produksi_detail_bhn_baku_id_produksi_detail_bhn_baku_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.produksi_detail_bhn_baku_id_produksi_detail_bhn_baku_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: produksi_detail_bhn_baku_id_produksi_detail_bhn_baku_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.produksi_detail_bhn_baku_id_produksi_detail_bhn_baku_seq OWNED BY public.produksi_detail_bhn_baku.id_produksi_detail_bhn_baku;


--
-- Name: produksi_detail_bop; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.produksi_detail_bop (
    id_produksi_detail_bop bigint NOT NULL,
    created_at timestamp without time zone DEFAULT now() NOT NULL,
    updated_at timestamp without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_produksi_header bigint NOT NULL,
    id_item bigint NOT NULL,
    kuantitas double precision NOT NULL
);


--
-- Name: produksi_detail_bop_id_produksi_detail_bop_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.produksi_detail_bop_id_produksi_detail_bop_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: produksi_detail_bop_id_produksi_detail_bop_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.produksi_detail_bop_id_produksi_detail_bop_seq OWNED BY public.produksi_detail_bop.id_produksi_detail_bop;


--
-- Name: produksi_detail_output; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.produksi_detail_output (
    id_produksi_detail_output bigint NOT NULL,
    id_produksi_header bigint NOT NULL,
    id_item bigint NOT NULL,
    kuantitas numeric(30,2) NOT NULL,
    created_at timestamp(0) without time zone NOT NULL,
    updated_at timestamp(0) without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint
);


--
-- Name: produksi_detail_output_id_produksi_detail_output_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.produksi_detail_output_id_produksi_detail_output_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: produksi_detail_output_id_produksi_detail_output_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.produksi_detail_output_id_produksi_detail_output_seq OWNED BY public.produksi_detail_output.id_produksi_detail_output;


--
-- Name: produksi_detail_tenaga_kerja; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.produksi_detail_tenaga_kerja (
    id_produksi_detail_tenaga_kerja bigint CONSTRAINT produksi_detail_tenaga_kerj_id_produksi_detail_tenaga__not_null NOT NULL,
    id_produksi_header bigint NOT NULL,
    id_pekerja bigint NOT NULL,
    biaya_tenaga_kerja numeric(10,2) NOT NULL,
    created_at timestamp(0) without time zone NOT NULL,
    updated_at timestamp(0) without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint
);


--
-- Name: produksi_detail_tenaga_kerja_id_produksi_detail_tenaga_kerj_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.produksi_detail_tenaga_kerja_id_produksi_detail_tenaga_kerj_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: produksi_detail_tenaga_kerja_id_produksi_detail_tenaga_kerj_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.produksi_detail_tenaga_kerja_id_produksi_detail_tenaga_kerj_seq OWNED BY public.produksi_detail_tenaga_kerja.id_produksi_detail_tenaga_kerja;


--
-- Name: produksi_header; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.produksi_header (
    id_produksi_header bigint NOT NULL,
    no_produksi character varying(191) NOT NULL,
    tgl_produksi date NOT NULL,
    status character varying(191) NOT NULL,
    keterangan text NOT NULL,
    created_at timestamp(0) without time zone NOT NULL,
    updated_at timestamp(0) without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    tgl_selesai date
);


--
-- Name: produksi_header_id_produksi_header_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.produksi_header_id_produksi_header_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: produksi_header_id_produksi_header_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.produksi_header_id_produksi_header_seq OWNED BY public.produksi_header.id_produksi_header;


--
-- Name: supplier; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.supplier (
    id_supplier bigint NOT NULL,
    nama_supplier character varying(100) NOT NULL,
    alamat_supplier text NOT NULL,
    no_telp_supplier character varying(50),
    created_at timestamp(0) without time zone NOT NULL,
    updated_at timestamp(0) without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_akun_hutang bigint NOT NULL,
    id_akun_uang_muka_pembelian bigint NOT NULL,
    jenis_supplier public.supplier_type NOT NULL
);


--
-- Name: supplier_id_supplier_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.supplier_id_supplier_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: supplier_id_supplier_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.supplier_id_supplier_seq OWNED BY public.supplier.id_supplier;


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(191) NOT NULL,
    email character varying(191) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(191) NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: vendor; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.vendor (
    id_vendor bigint NOT NULL,
    nama_vendor character varying(100) NOT NULL,
    alamat_vendor text NOT NULL,
    no_telp_vendor character varying(50),
    created_at timestamp(0) without time zone NOT NULL,
    updated_at timestamp(0) without time zone,
    user_id_created bigint NOT NULL,
    user_id_updated bigint,
    id_akun_hutang bigint NOT NULL
);


--
-- Name: vendor_id_vendor_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.vendor_id_vendor_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: vendor_id_vendor_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.vendor_id_vendor_seq OWNED BY public.vendor.id_vendor;


--
-- Name: akun id_akun; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.akun ALTER COLUMN id_akun SET DEFAULT nextval('public.akun_id_akun_seq'::regclass);


--
-- Name: aset id_aset; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.aset ALTER COLUMN id_aset SET DEFAULT nextval('public.aset_id_aset_seq'::regclass);


--
-- Name: biaya id_biaya; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.biaya ALTER COLUMN id_biaya SET DEFAULT nextval('public.biaya_id_biaya_seq'::regclass);


--
-- Name: bom_bbb id_bom_bbb; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bom_bbb ALTER COLUMN id_bom_bbb SET DEFAULT nextval('public.bom_bbb_id_bom_bbb_seq'::regclass);


--
-- Name: bom_bop id_bom_bop; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bom_bop ALTER COLUMN id_bom_bop SET DEFAULT nextval('public.bom_bop_id_bom_bop_seq'::regclass);


--
-- Name: bom_btk id_bom_btk; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bom_btk ALTER COLUMN id_bom_btk SET DEFAULT nextval('public.bom_btk_id_bom_btk_seq'::regclass);


--
-- Name: depresiasi_aset id_depresiasi_aset; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.depresiasi_aset ALTER COLUMN id_depresiasi_aset SET DEFAULT nextval('public.depresiasi_aset_id_depresiasi_aset_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: inventaris id_inventaris; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inventaris ALTER COLUMN id_inventaris SET DEFAULT nextval('public.inventaris_id_inventaris_seq'::regclass);


--
-- Name: item id_item; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item ALTER COLUMN id_item SET DEFAULT nextval('public.item_id_item_seq'::regclass);


--
-- Name: item_satuan id_item_satuan; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item_satuan ALTER COLUMN id_item_satuan SET DEFAULT nextval('public.item_satuan_id_item_satuan_seq'::regclass);


--
-- Name: jenis_akun id_jenis_akun; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jenis_akun ALTER COLUMN id_jenis_akun SET DEFAULT nextval('public.jenis_akun_id_jenis_akun_seq'::regclass);


--
-- Name: jurnal_detail id_jurnal_detail; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jurnal_detail ALTER COLUMN id_jurnal_detail SET DEFAULT nextval('public.jurnal_detail_id_jurnal_detail_seq'::regclass);


--
-- Name: jurnal_header id_jurnal_header; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jurnal_header ALTER COLUMN id_jurnal_header SET DEFAULT nextval('public.jurnal_header_id_jurnal_header_seq'::regclass);


--
-- Name: kas id_kas; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.kas ALTER COLUMN id_kas SET DEFAULT nextval('public.kas_id_kas_seq'::regclass);


--
-- Name: kategori_aset id_kategori_aset; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.kategori_aset ALTER COLUMN id_kategori_aset SET DEFAULT nextval('public.kategori_aset_id_kategori_aset_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: pekerja id_pekerja; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pekerja ALTER COLUMN id_pekerja SET DEFAULT nextval('public.pekerja_id_pekerja_seq'::regclass);


--
-- Name: pelanggan id_pelanggan; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelanggan ALTER COLUMN id_pelanggan SET DEFAULT nextval('public.pelanggan_id_pelanggan_seq'::regclass);


--
-- Name: pelepasan_aset id_pelepasan_aset; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelepasan_aset ALTER COLUMN id_pelepasan_aset SET DEFAULT nextval('public.pelepasan_aset_id_pelepasan_aset_seq'::regclass);


--
-- Name: pelunasan_aset id_pelunasan_aset; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelunasan_aset ALTER COLUMN id_pelunasan_aset SET DEFAULT nextval('public.pelunasan_aset_id_pelunasan_aset_seq'::regclass);


--
-- Name: pelunasan_kredit id_pelunasan_kredit; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelunasan_kredit ALTER COLUMN id_pelunasan_kredit SET DEFAULT nextval('public.pelunasan_kredit_id_pelunasan_kredit_seq'::regclass);


--
-- Name: pelunasan_pembelian id_pelunasan; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelunasan_pembelian ALTER COLUMN id_pelunasan SET DEFAULT nextval('public.pelunasan_pembelian_id_pelunasan_seq'::regclass);


--
-- Name: pembayaran_upah id_pembayaran_upah; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembayaran_upah ALTER COLUMN id_pembayaran_upah SET DEFAULT nextval('public.pembayaran_upah_id_pembayaran_upah_seq'::regclass);


--
-- Name: pembelian_tunai_detail id_pembelian_tunai_detail; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembelian_tunai_detail ALTER COLUMN id_pembelian_tunai_detail SET DEFAULT nextval('public.pembelian_tunai_detail_id_pembelian_tunai_detail_seq'::regclass);


--
-- Name: pembelian_tunai_header id_pembelian_tunai_header; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembelian_tunai_header ALTER COLUMN id_pembelian_tunai_header SET DEFAULT nextval('public.pembelian_tunai_header_id_pembelian_tunai_seq'::regclass);


--
-- Name: pemesanan_detail id_pemesanan_detail; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_detail ALTER COLUMN id_pemesanan_detail SET DEFAULT nextval('public.pemesanan_detail_id_pemesanan_detail_seq'::regclass);


--
-- Name: pemesanan_header id_pemesanan_header; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_header ALTER COLUMN id_pemesanan_header SET DEFAULT nextval('public.pemesanan_header_id_pemesanan_header_seq'::regclass);


--
-- Name: pemesanan_penjualan_detail id_pemesanan_penjualan_detail; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_penjualan_detail ALTER COLUMN id_pemesanan_penjualan_detail SET DEFAULT nextval('public.pemesanan_penjualan_detail_id_pemesanan_penjualan_detail_seq'::regclass);


--
-- Name: pemesanan_penjualan_header id_pemesanan_penjualan_header; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_penjualan_header ALTER COLUMN id_pemesanan_penjualan_header SET DEFAULT nextval('public.pemesanan_penjualan_header_id_pemesanan_penjualan_header_seq'::regclass);


--
-- Name: penerimaan_detail id_penerimaan_detail; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penerimaan_detail ALTER COLUMN id_penerimaan_detail SET DEFAULT nextval('public.penerimaan_detail_id_penerimaan_detail_seq'::regclass);


--
-- Name: penerimaan_header id_penerimaan_header; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penerimaan_header ALTER COLUMN id_penerimaan_header SET DEFAULT nextval('public.penerimaan_header_id_penerimaan_header_seq'::regclass);


--
-- Name: pengambilan id_pengambilan; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengambilan ALTER COLUMN id_pengambilan SET DEFAULT nextval('public.pengambilan_id_pengambilan_seq'::regclass);


--
-- Name: pengeluaran_aset id_pengeluaran_aset; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengeluaran_aset ALTER COLUMN id_pengeluaran_aset SET DEFAULT nextval('public.pengeluaran_aset_id_pengeluaran_aset_seq'::regclass);


--
-- Name: pengeluaran_biaya id_pengeluaran_biaya; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengeluaran_biaya ALTER COLUMN id_pengeluaran_biaya SET DEFAULT nextval('public.pengeluaran_biaya_id_pengeluaran_biaya_seq'::regclass);


--
-- Name: pengiriman_detail id_pengiriman_detail; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengiriman_detail ALTER COLUMN id_pengiriman_detail SET DEFAULT nextval('public.pengiriman_detail_id_pengiriman_detail_seq'::regclass);


--
-- Name: pengiriman_header id_pengiriman_header; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengiriman_header ALTER COLUMN id_pengiriman_header SET DEFAULT nextval('public.pengiriman_header_id_pengiriman_header_seq'::regclass);


--
-- Name: penjualan_tunai_detail id_penjualan_tunai_detail; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penjualan_tunai_detail ALTER COLUMN id_penjualan_tunai_detail SET DEFAULT nextval('public.penjualan_tunai_detail_id_penjualan_tunai_detail_seq'::regclass);


--
-- Name: penjualan_tunai_header id_penjualan_tunai_header; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penjualan_tunai_header ALTER COLUMN id_penjualan_tunai_header SET DEFAULT nextval('public.penjualan_tunai_header_id_penjualan_tunai_header_seq'::regclass);


--
-- Name: perolehan_aset_detail id_perolehan_aset_detail; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.perolehan_aset_detail ALTER COLUMN id_perolehan_aset_detail SET DEFAULT nextval('public.perolehan_aset_detail_id_perolehan_aset_detail_seq'::regclass);


--
-- Name: perolehan_aset_header id_perolehan_aset_header; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.perolehan_aset_header ALTER COLUMN id_perolehan_aset_header SET DEFAULT nextval('public.perolehan_aset_header_id_perolehan_aset_header_seq'::regclass);


--
-- Name: persediaan id_persediaan_header; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.persediaan ALTER COLUMN id_persediaan_header SET DEFAULT nextval('public.persediaan_id_persediaan_header_seq'::regclass);


--
-- Name: personal_access_tokens id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personal_access_tokens ALTER COLUMN id SET DEFAULT nextval('public.personal_access_tokens_id_seq'::regclass);


--
-- Name: produksi_detail_bhn_baku id_produksi_detail_bhn_baku; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_bhn_baku ALTER COLUMN id_produksi_detail_bhn_baku SET DEFAULT nextval('public.produksi_detail_bhn_baku_id_produksi_detail_bhn_baku_seq'::regclass);


--
-- Name: produksi_detail_bop id_produksi_detail_bop; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_bop ALTER COLUMN id_produksi_detail_bop SET DEFAULT nextval('public.produksi_detail_bop_id_produksi_detail_bop_seq'::regclass);


--
-- Name: produksi_detail_output id_produksi_detail_output; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_output ALTER COLUMN id_produksi_detail_output SET DEFAULT nextval('public.produksi_detail_output_id_produksi_detail_output_seq'::regclass);


--
-- Name: produksi_detail_tenaga_kerja id_produksi_detail_tenaga_kerja; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_tenaga_kerja ALTER COLUMN id_produksi_detail_tenaga_kerja SET DEFAULT nextval('public.produksi_detail_tenaga_kerja_id_produksi_detail_tenaga_kerj_seq'::regclass);


--
-- Name: produksi_header id_produksi_header; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_header ALTER COLUMN id_produksi_header SET DEFAULT nextval('public.produksi_header_id_produksi_header_seq'::regclass);


--
-- Name: supplier id_supplier; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.supplier ALTER COLUMN id_supplier SET DEFAULT nextval('public.supplier_id_supplier_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Name: vendor id_vendor; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vendor ALTER COLUMN id_vendor SET DEFAULT nextval('public.vendor_id_vendor_seq'::regclass);


--
-- Name: akun_default akun_default_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.akun_default
    ADD CONSTRAINT akun_default_pkey PRIMARY KEY (id_akun_default);


--
-- Name: akun akun_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.akun
    ADD CONSTRAINT akun_pkey PRIMARY KEY (id_akun);


--
-- Name: aset aset_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.aset
    ADD CONSTRAINT aset_pkey PRIMARY KEY (id_aset);


--
-- Name: biaya biaya_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.biaya
    ADD CONSTRAINT biaya_pkey PRIMARY KEY (id_biaya);


--
-- Name: bom_bbb bom_bbb_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bom_bbb
    ADD CONSTRAINT bom_bbb_pkey PRIMARY KEY (id_bom_bbb);


--
-- Name: bom_bop bom_bop_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bom_bop
    ADD CONSTRAINT bom_bop_pkey PRIMARY KEY (id_bom_bop);


--
-- Name: bom_btk bom_btk_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bom_btk
    ADD CONSTRAINT bom_btk_pkey PRIMARY KEY (id_bom_btk);


--
-- Name: depresiasi_aset depresiasi_aset_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.depresiasi_aset
    ADD CONSTRAINT depresiasi_aset_pkey PRIMARY KEY (id_depresiasi_aset);


--
-- Name: depresiasi_aset depresiasi_aset_tgl_depresiasi_aset_id_inventaris_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.depresiasi_aset
    ADD CONSTRAINT depresiasi_aset_tgl_depresiasi_aset_id_inventaris_key UNIQUE (tgl_depresiasi_aset, id_inventaris);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: inventaris inventaris_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inventaris
    ADD CONSTRAINT inventaris_pkey PRIMARY KEY (id_inventaris);


--
-- Name: item item_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item
    ADD CONSTRAINT item_pkey PRIMARY KEY (id_item);


--
-- Name: item_satuan item_satuan_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item_satuan
    ADD CONSTRAINT item_satuan_pkey PRIMARY KEY (id_item_satuan);


--
-- Name: jenis_akun jenis_akun_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jenis_akun
    ADD CONSTRAINT jenis_akun_pkey PRIMARY KEY (id_jenis_akun);


--
-- Name: jurnal_detail jurnal_detail_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jurnal_detail
    ADD CONSTRAINT jurnal_detail_pkey PRIMARY KEY (id_jurnal_detail);


--
-- Name: jurnal_header jurnal_header_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jurnal_header
    ADD CONSTRAINT jurnal_header_pkey PRIMARY KEY (id_jurnal_header);


--
-- Name: kas kas_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.kas
    ADD CONSTRAINT kas_pkey PRIMARY KEY (id_kas);


--
-- Name: kategori_aset kategori_aset_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.kategori_aset
    ADD CONSTRAINT kategori_aset_pkey PRIMARY KEY (id_kategori_aset);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: pekerja pekerja_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pekerja
    ADD CONSTRAINT pekerja_pkey PRIMARY KEY (id_pekerja);


--
-- Name: pelanggan pelanggan_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelanggan
    ADD CONSTRAINT pelanggan_pkey PRIMARY KEY (id_pelanggan);


--
-- Name: pelepasan_aset pelepasan_aset_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelepasan_aset
    ADD CONSTRAINT pelepasan_aset_pkey PRIMARY KEY (id_pelepasan_aset);


--
-- Name: pelunasan_aset pelunasan_aset_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelunasan_aset
    ADD CONSTRAINT pelunasan_aset_pkey PRIMARY KEY (id_pelunasan_aset);


--
-- Name: pelunasan_kredit pelunasan_kredit_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelunasan_kredit
    ADD CONSTRAINT pelunasan_kredit_pkey PRIMARY KEY (id_pelunasan_kredit);


--
-- Name: pelunasan_pembelian pelunasan_pembelian_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelunasan_pembelian
    ADD CONSTRAINT pelunasan_pembelian_pkey PRIMARY KEY (id_pelunasan);


--
-- Name: pembayaran_upah pembayaran_upah_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembayaran_upah
    ADD CONSTRAINT pembayaran_upah_pkey PRIMARY KEY (id_pembayaran_upah);


--
-- Name: pembelian_tunai_detail pembelian_tunai_detail_id_pembelian_tunai_header_id_item_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembelian_tunai_detail
    ADD CONSTRAINT pembelian_tunai_detail_id_pembelian_tunai_header_id_item_key UNIQUE (id_pembelian_tunai_header, id_item);


--
-- Name: pembelian_tunai_detail pembelian_tunai_detail_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembelian_tunai_detail
    ADD CONSTRAINT pembelian_tunai_detail_pkey PRIMARY KEY (id_pembelian_tunai_detail);


--
-- Name: pembelian_tunai_header pembelian_tunai_header_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembelian_tunai_header
    ADD CONSTRAINT pembelian_tunai_header_pkey PRIMARY KEY (id_pembelian_tunai_header);


--
-- Name: pemesanan_detail pemesanan_detail_id_item_id_pemesanan_header_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_detail
    ADD CONSTRAINT pemesanan_detail_id_item_id_pemesanan_header_key UNIQUE (id_item, id_pemesanan_header);


--
-- Name: pemesanan_detail pemesanan_detail_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_detail
    ADD CONSTRAINT pemesanan_detail_pkey PRIMARY KEY (id_pemesanan_detail);


--
-- Name: pemesanan_header pemesanan_header_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_header
    ADD CONSTRAINT pemesanan_header_pkey PRIMARY KEY (id_pemesanan_header);


--
-- Name: pemesanan_penjualan_detail pemesanan_penjualan_detail_id_pemesanan_penjualan_header_id_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_penjualan_detail
    ADD CONSTRAINT pemesanan_penjualan_detail_id_pemesanan_penjualan_header_id_key UNIQUE (id_pemesanan_penjualan_header, id_item);


--
-- Name: pemesanan_penjualan_detail pemesanan_penjualan_detail_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_penjualan_detail
    ADD CONSTRAINT pemesanan_penjualan_detail_pkey PRIMARY KEY (id_pemesanan_penjualan_detail);


--
-- Name: pemesanan_penjualan_header pemesanan_penjualan_header_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_penjualan_header
    ADD CONSTRAINT pemesanan_penjualan_header_pkey PRIMARY KEY (id_pemesanan_penjualan_header);


--
-- Name: penerimaan_detail penerimaan_detail_id_penerimaan_header_id_item_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penerimaan_detail
    ADD CONSTRAINT penerimaan_detail_id_penerimaan_header_id_item_key UNIQUE (id_penerimaan_header, id_item);


--
-- Name: penerimaan_detail penerimaan_detail_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penerimaan_detail
    ADD CONSTRAINT penerimaan_detail_pkey PRIMARY KEY (id_penerimaan_detail);


--
-- Name: penerimaan_header penerimaan_header_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penerimaan_header
    ADD CONSTRAINT penerimaan_header_pkey PRIMARY KEY (id_penerimaan_header);


--
-- Name: pengambilan pengambilan_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengambilan
    ADD CONSTRAINT pengambilan_pkey PRIMARY KEY (id_pengambilan);


--
-- Name: pengeluaran_aset pengeluaran_aset_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengeluaran_aset
    ADD CONSTRAINT pengeluaran_aset_pkey PRIMARY KEY (id_pengeluaran_aset);


--
-- Name: pengeluaran_biaya pengeluaran_biaya_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengeluaran_biaya
    ADD CONSTRAINT pengeluaran_biaya_pkey PRIMARY KEY (id_pengeluaran_biaya, created_at);


--
-- Name: pengiriman_detail pengiriman_detail_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengiriman_detail
    ADD CONSTRAINT pengiriman_detail_pkey PRIMARY KEY (id_pengiriman_detail);


--
-- Name: pengiriman_header pengiriman_header_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengiriman_header
    ADD CONSTRAINT pengiriman_header_pkey PRIMARY KEY (id_pengiriman_header);


--
-- Name: penjualan_tunai_detail penjualan_tunai_detail_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penjualan_tunai_detail
    ADD CONSTRAINT penjualan_tunai_detail_pkey PRIMARY KEY (id_penjualan_tunai_detail);


--
-- Name: penjualan_tunai_header penjualan_tunai_header_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penjualan_tunai_header
    ADD CONSTRAINT penjualan_tunai_header_pkey PRIMARY KEY (id_penjualan_tunai_header);


--
-- Name: perolehan_aset_detail perolehan_aset_detail_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.perolehan_aset_detail
    ADD CONSTRAINT perolehan_aset_detail_pkey PRIMARY KEY (id_perolehan_aset_detail);


--
-- Name: perolehan_aset_header perolehan_aset_header_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.perolehan_aset_header
    ADD CONSTRAINT perolehan_aset_header_pkey PRIMARY KEY (id_perolehan_aset_header);


--
-- Name: persediaan persediaan_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.persediaan
    ADD CONSTRAINT persediaan_pkey PRIMARY KEY (id_persediaan_header);


--
-- Name: personal_access_tokens personal_access_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_pkey PRIMARY KEY (id);


--
-- Name: personal_access_tokens personal_access_tokens_token_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_token_unique UNIQUE (token);


--
-- Name: produksi_detail_bhn_baku produksi_detail_bhn_baku_id_produksi_header_id_item_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_bhn_baku
    ADD CONSTRAINT produksi_detail_bhn_baku_id_produksi_header_id_item_key UNIQUE (id_produksi_header, id_item);


--
-- Name: produksi_detail_bhn_baku produksi_detail_bhn_baku_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_bhn_baku
    ADD CONSTRAINT produksi_detail_bhn_baku_pkey PRIMARY KEY (id_produksi_detail_bhn_baku);


--
-- Name: produksi_detail_bop produksi_detail_bop_id_produksi_header_id_item_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_bop
    ADD CONSTRAINT produksi_detail_bop_id_produksi_header_id_item_key UNIQUE (id_produksi_header, id_item);


--
-- Name: produksi_detail_bop produksi_detail_bop_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_bop
    ADD CONSTRAINT produksi_detail_bop_pkey PRIMARY KEY (id_produksi_detail_bop);


--
-- Name: produksi_detail_output produksi_detail_output_id_produksi_header_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_output
    ADD CONSTRAINT produksi_detail_output_id_produksi_header_key UNIQUE (id_produksi_header);


--
-- Name: produksi_detail_output produksi_detail_output_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_output
    ADD CONSTRAINT produksi_detail_output_pkey PRIMARY KEY (id_produksi_detail_output);


--
-- Name: produksi_detail_tenaga_kerja produksi_detail_tenaga_kerja_id_produksi_header_id_pekerja_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_tenaga_kerja
    ADD CONSTRAINT produksi_detail_tenaga_kerja_id_produksi_header_id_pekerja_key UNIQUE (id_produksi_header, id_pekerja);


--
-- Name: produksi_detail_tenaga_kerja produksi_detail_tenaga_kerja_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_tenaga_kerja
    ADD CONSTRAINT produksi_detail_tenaga_kerja_pkey PRIMARY KEY (id_produksi_detail_tenaga_kerja);


--
-- Name: produksi_header produksi_header_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_header
    ADD CONSTRAINT produksi_header_pkey PRIMARY KEY (id_produksi_header);


--
-- Name: supplier supplier_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.supplier
    ADD CONSTRAINT supplier_pkey PRIMARY KEY (id_supplier);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: vendor vendor_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vendor
    ADD CONSTRAINT vendor_pkey PRIMARY KEY (id_vendor);


--
-- Name: jurnal_header_unique_id_transaksi_jenis_transaksi; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX jurnal_header_unique_id_transaksi_jenis_transaksi ON public.jurnal_header USING btree (id_transaksi, jenis_transaksi) WHERE (id_transaksi IS NOT NULL);


--
-- Name: personal_access_tokens_tokenable_type_tokenable_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX personal_access_tokens_tokenable_type_tokenable_id_index ON public.personal_access_tokens USING btree (tokenable_type, tokenable_id);


--
-- Name: akun_default akun_default_id_akun_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.akun_default
    ADD CONSTRAINT akun_default_id_akun_fkey FOREIGN KEY (id_akun) REFERENCES public.akun(id_akun) ON UPDATE CASCADE ON DELETE SET NULL;


--
-- Name: akun akun_id_jenis_akun_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.akun
    ADD CONSTRAINT akun_id_jenis_akun_fkey FOREIGN KEY (id_jenis_akun) REFERENCES public.jenis_akun(id_jenis_akun) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: aset aset_id_kategori_aset_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.aset
    ADD CONSTRAINT aset_id_kategori_aset_fkey FOREIGN KEY (id_kategori_aset) REFERENCES public.kategori_aset(id_kategori_aset) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: biaya biaya_id_akun_biaya_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.biaya
    ADD CONSTRAINT biaya_id_akun_biaya_fkey FOREIGN KEY (id_akun_biaya) REFERENCES public.akun(id_akun) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: bom_bbb bom_bbb_id_item_bbb_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bom_bbb
    ADD CONSTRAINT bom_bbb_id_item_bbb_fkey FOREIGN KEY (id_item_bbb) REFERENCES public.item(id_item) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: bom_bbb bom_bbb_id_item_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bom_bbb
    ADD CONSTRAINT bom_bbb_id_item_fkey FOREIGN KEY (id_item) REFERENCES public.item(id_item) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: bom_bbb bom_bbb_id_item_satuan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bom_bbb
    ADD CONSTRAINT bom_bbb_id_item_satuan_fkey FOREIGN KEY (id_item_satuan) REFERENCES public.item_satuan(id_item_satuan) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: bom_bop bom_bop_id_item_bop_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bom_bop
    ADD CONSTRAINT bom_bop_id_item_bop_fkey FOREIGN KEY (id_item_bop) REFERENCES public.item(id_item) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: bom_bop bom_bop_id_item_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bom_bop
    ADD CONSTRAINT bom_bop_id_item_fkey FOREIGN KEY (id_item) REFERENCES public.item(id_item) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: bom_bop bom_bop_id_item_satuan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bom_bop
    ADD CONSTRAINT bom_bop_id_item_satuan_fkey FOREIGN KEY (id_item_satuan) REFERENCES public.item_satuan(id_item_satuan) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: bom_btk bom_btk_id_item_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bom_btk
    ADD CONSTRAINT bom_btk_id_item_fkey FOREIGN KEY (id_item) REFERENCES public.item(id_item) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: bom_btk bom_btk_id_pekerja_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bom_btk
    ADD CONSTRAINT bom_btk_id_pekerja_fkey FOREIGN KEY (id_pekerja) REFERENCES public.pekerja(id_pekerja) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: depresiasi_aset depresiasi_aset_id_inventaris _fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.depresiasi_aset
    ADD CONSTRAINT "depresiasi_aset_id_inventaris _fkey" FOREIGN KEY (id_inventaris) REFERENCES public.inventaris(id_inventaris) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: inventaris inventaris_id_aset_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inventaris
    ADD CONSTRAINT inventaris_id_aset_fkey FOREIGN KEY (id_aset) REFERENCES public.aset(id_aset) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: inventaris inventaris_id_perolehan_aset_detail_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inventaris
    ADD CONSTRAINT inventaris_id_perolehan_aset_detail_fkey FOREIGN KEY (id_perolehan_aset_detail) REFERENCES public.perolehan_aset_detail(id_perolehan_aset_detail) ON UPDATE CASCADE ON DELETE CASCADE NOT VALID;


--
-- Name: item item_id_akun_hpp_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item
    ADD CONSTRAINT item_id_akun_hpp_fkey FOREIGN KEY (id_akun_hpp) REFERENCES public.akun(id_akun) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: item item_id_akun_penjualan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item
    ADD CONSTRAINT item_id_akun_penjualan_fkey FOREIGN KEY (id_akun_penjualan) REFERENCES public.akun(id_akun) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: item item_id_akun_persediaan_dalam_perjalanan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item
    ADD CONSTRAINT item_id_akun_persediaan_dalam_perjalanan_fkey FOREIGN KEY (id_akun_persediaan_dalam_perjalanan) REFERENCES public.akun(id_akun) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: item item_id_akun_persediaan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item
    ADD CONSTRAINT item_id_akun_persediaan_fkey FOREIGN KEY (id_akun_persediaan) REFERENCES public.akun(id_akun) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: item_satuan item_satuan_id_item_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item_satuan
    ADD CONSTRAINT item_satuan_id_item_fkey FOREIGN KEY (id_item) REFERENCES public.item(id_item) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: jurnal_detail jurnal_detail_id_akun_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jurnal_detail
    ADD CONSTRAINT jurnal_detail_id_akun_fkey FOREIGN KEY (id_akun) REFERENCES public.akun(id_akun) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: jurnal_detail jurnal_detail_id_jurnal_header_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jurnal_detail
    ADD CONSTRAINT jurnal_detail_id_jurnal_header_fkey FOREIGN KEY (id_jurnal_header) REFERENCES public.jurnal_header(id_jurnal_header) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: kas kas_id_akun_kas_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.kas
    ADD CONSTRAINT kas_id_akun_kas_foreign FOREIGN KEY (id_akun_kas) REFERENCES public.akun(id_akun) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: pekerja pekerja_id_akun_biaya_upah_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pekerja
    ADD CONSTRAINT pekerja_id_akun_biaya_upah_fkey FOREIGN KEY (id_akun_biaya_upah) REFERENCES public.akun(id_akun) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pekerja pekerja_id_akun_utang_upah_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pekerja
    ADD CONSTRAINT pekerja_id_akun_utang_upah_fkey FOREIGN KEY (id_akun_utang_upah) REFERENCES public.akun(id_akun) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pelanggan pelanggan_id_akun_piutang_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelanggan
    ADD CONSTRAINT pelanggan_id_akun_piutang_fkey FOREIGN KEY (id_akun_piutang) REFERENCES public.akun(id_akun) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pelepasan_aset pelepasan_aset_id_inventaris_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelepasan_aset
    ADD CONSTRAINT pelepasan_aset_id_inventaris_fkey FOREIGN KEY (id_inventaris) REFERENCES public.inventaris(id_inventaris) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: pelepasan_aset pelepasan_aset_id_kas_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelepasan_aset
    ADD CONSTRAINT pelepasan_aset_id_kas_fkey FOREIGN KEY (id_kas) REFERENCES public.kas(id_kas) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: pelunasan_aset pelunasan_aset_id_kas_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelunasan_aset
    ADD CONSTRAINT pelunasan_aset_id_kas_fkey FOREIGN KEY (id_kas) REFERENCES public.kas(id_kas) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: pelunasan_aset pelunasan_aset_id_perolehan_aset_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelunasan_aset
    ADD CONSTRAINT pelunasan_aset_id_perolehan_aset_fkey FOREIGN KEY (id_perolehan_aset) REFERENCES public.perolehan_aset_header(id_perolehan_aset_header) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pelunasan_kredit pelunasan_kredit_id_kas_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelunasan_kredit
    ADD CONSTRAINT pelunasan_kredit_id_kas_fkey FOREIGN KEY (id_kas) REFERENCES public.kas(id_kas) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pelunasan_kredit pelunasan_kredit_id_pengiriman_header_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelunasan_kredit
    ADD CONSTRAINT pelunasan_kredit_id_pengiriman_header_fkey FOREIGN KEY (id_pengiriman_header) REFERENCES public.pengiriman_header(id_pengiriman_header) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pelunasan_pembelian pelunasan_pembelian_id_penerimaan_header_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelunasan_pembelian
    ADD CONSTRAINT pelunasan_pembelian_id_penerimaan_header_fkey FOREIGN KEY (id_penerimaan_header) REFERENCES public.penerimaan_header(id_penerimaan_header) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pembayaran_upah pembayaran_upah_id_kas_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembayaran_upah
    ADD CONSTRAINT pembayaran_upah_id_kas_fkey FOREIGN KEY (id_kas) REFERENCES public.kas(id_kas) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pembayaran_upah pembayaran_upah_id_produksi_detail_tenaga_kerja_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembayaran_upah
    ADD CONSTRAINT pembayaran_upah_id_produksi_detail_tenaga_kerja_fkey FOREIGN KEY (id_produksi_detail_tenaga_kerja) REFERENCES public.produksi_detail_tenaga_kerja(id_produksi_detail_tenaga_kerja) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pembelian_tunai_detail pembelian_tunai_detail_id_item_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembelian_tunai_detail
    ADD CONSTRAINT pembelian_tunai_detail_id_item_fkey FOREIGN KEY (id_item) REFERENCES public.item(id_item) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pembelian_tunai_detail pembelian_tunai_detail_id_item_satuan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembelian_tunai_detail
    ADD CONSTRAINT pembelian_tunai_detail_id_item_satuan_fkey FOREIGN KEY (id_item_satuan) REFERENCES public.item_satuan(id_item_satuan) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pembelian_tunai_detail pembelian_tunai_detail_id_pembelian_tunai_header_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembelian_tunai_detail
    ADD CONSTRAINT pembelian_tunai_detail_id_pembelian_tunai_header_fkey FOREIGN KEY (id_pembelian_tunai_header) REFERENCES public.pembelian_tunai_header(id_pembelian_tunai_header) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pembelian_tunai_header pembelian_tunai_header_id_kas_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembelian_tunai_header
    ADD CONSTRAINT pembelian_tunai_header_id_kas_fkey FOREIGN KEY (id_kas) REFERENCES public.kas(id_kas) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: pembelian_tunai_header pembelian_tunai_header_id_supplier_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembelian_tunai_header
    ADD CONSTRAINT pembelian_tunai_header_id_supplier_fkey FOREIGN KEY (id_supplier) REFERENCES public.supplier(id_supplier) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: pemesanan_detail pemesanan_detail_id_item_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_detail
    ADD CONSTRAINT pemesanan_detail_id_item_fkey FOREIGN KEY (id_item) REFERENCES public.item(id_item) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pemesanan_detail pemesanan_detail_id_item_satuan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_detail
    ADD CONSTRAINT pemesanan_detail_id_item_satuan_fkey FOREIGN KEY (id_item_satuan) REFERENCES public.item_satuan(id_item_satuan) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pemesanan_detail pemesanan_detail_id_pemesanan_header_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_detail
    ADD CONSTRAINT pemesanan_detail_id_pemesanan_header_fkey FOREIGN KEY (id_pemesanan_header) REFERENCES public.pemesanan_header(id_pemesanan_header) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pemesanan_header pemesanan_header_id_kas_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_header
    ADD CONSTRAINT pemesanan_header_id_kas_fkey FOREIGN KEY (id_kas) REFERENCES public.kas(id_kas) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pemesanan_header pemesanan_header_id_supplier_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_header
    ADD CONSTRAINT pemesanan_header_id_supplier_fkey FOREIGN KEY (id_supplier) REFERENCES public.supplier(id_supplier) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pemesanan_penjualan_detail pemesanan_penjualan_detail_id_item_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_penjualan_detail
    ADD CONSTRAINT pemesanan_penjualan_detail_id_item_fkey FOREIGN KEY (id_item) REFERENCES public.item(id_item) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pemesanan_penjualan_detail pemesanan_penjualan_detail_id_pemesanan_penjualan_header_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_penjualan_detail
    ADD CONSTRAINT pemesanan_penjualan_detail_id_pemesanan_penjualan_header_fkey FOREIGN KEY (id_pemesanan_penjualan_header) REFERENCES public.pemesanan_penjualan_header(id_pemesanan_penjualan_header) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pemesanan_penjualan_header pemesanan_penjualan_header_id_pelanggan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pemesanan_penjualan_header
    ADD CONSTRAINT pemesanan_penjualan_header_id_pelanggan_fkey FOREIGN KEY (id_pelanggan) REFERENCES public.pelanggan(id_pelanggan) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: penerimaan_detail penerimaan_detail_id_item_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penerimaan_detail
    ADD CONSTRAINT penerimaan_detail_id_item_fkey FOREIGN KEY (id_item) REFERENCES public.item(id_item) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: penerimaan_detail penerimaan_detail_id_item_satuan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penerimaan_detail
    ADD CONSTRAINT penerimaan_detail_id_item_satuan_fkey FOREIGN KEY (id_item_satuan) REFERENCES public.item_satuan(id_item_satuan) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: penerimaan_detail penerimaan_detail_id_penerimaan_header_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penerimaan_detail
    ADD CONSTRAINT penerimaan_detail_id_penerimaan_header_fkey FOREIGN KEY (id_penerimaan_header) REFERENCES public.penerimaan_header(id_penerimaan_header) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: penerimaan_header penerimaan_header_id_pemesanan_header_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penerimaan_header
    ADD CONSTRAINT penerimaan_header_id_pemesanan_header_fkey FOREIGN KEY (id_pemesanan_header) REFERENCES public.pemesanan_header(id_pemesanan_header) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pengambilan pengambilan_id_item_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengambilan
    ADD CONSTRAINT pengambilan_id_item_fkey FOREIGN KEY (id_item) REFERENCES public.item(id_item) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pengambilan pengambilan_id_pengiriman_detail_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengambilan
    ADD CONSTRAINT pengambilan_id_pengiriman_detail_fkey FOREIGN KEY (id_pengiriman_detail) REFERENCES public.pengiriman_detail(id_pengiriman_detail) ON UPDATE CASCADE ON DELETE CASCADE NOT VALID;


--
-- Name: pengambilan pengambilan_id_penjualan_tunai_detail_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengambilan
    ADD CONSTRAINT pengambilan_id_penjualan_tunai_detail_fkey FOREIGN KEY (id_penjualan_tunai_detail) REFERENCES public.penjualan_tunai_detail(id_penjualan_tunai_detail) ON UPDATE CASCADE ON DELETE CASCADE NOT VALID;


--
-- Name: pengambilan pengambilan_id_persediaan_header_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengambilan
    ADD CONSTRAINT pengambilan_id_persediaan_header_fkey FOREIGN KEY (id_persediaan_header) REFERENCES public.persediaan(id_persediaan_header) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pengambilan pengambilan_id_produksi_detail_bhn_baku_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengambilan
    ADD CONSTRAINT pengambilan_id_produksi_detail_bhn_baku_fkey FOREIGN KEY (id_produksi_detail_bhn_baku) REFERENCES public.produksi_detail_bhn_baku(id_produksi_detail_bhn_baku) ON UPDATE CASCADE ON DELETE CASCADE NOT VALID;


--
-- Name: pengambilan pengambilan_id_produksi_detail_bop_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengambilan
    ADD CONSTRAINT pengambilan_id_produksi_detail_bop_fkey FOREIGN KEY (id_produksi_detail_bop) REFERENCES public.produksi_detail_bop(id_produksi_detail_bop) ON UPDATE CASCADE ON DELETE CASCADE NOT VALID;


--
-- Name: pengeluaran_aset pengeluaran_aset_id_inventaris_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengeluaran_aset
    ADD CONSTRAINT pengeluaran_aset_id_inventaris_fkey FOREIGN KEY (id_inventaris) REFERENCES public.inventaris(id_inventaris) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: pengeluaran_aset pengeluaran_aset_id_pelepasan_aset_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengeluaran_aset
    ADD CONSTRAINT pengeluaran_aset_id_pelepasan_aset_fkey FOREIGN KEY (id_pelepasan_aset) REFERENCES public.pelepasan_aset(id_pelepasan_aset) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: pengeluaran_biaya pengeluaran_biaya_id_biaya_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengeluaran_biaya
    ADD CONSTRAINT pengeluaran_biaya_id_biaya_fkey FOREIGN KEY (id_biaya) REFERENCES public.biaya(id_biaya) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: pengeluaran_biaya pengeluaran_biaya_id_kas_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengeluaran_biaya
    ADD CONSTRAINT pengeluaran_biaya_id_kas_fkey FOREIGN KEY (id_kas) REFERENCES public.kas(id_kas) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: pengiriman_detail pengiriman_detail_id_item_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengiriman_detail
    ADD CONSTRAINT pengiriman_detail_id_item_fkey FOREIGN KEY (id_item) REFERENCES public.item(id_item) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pengiriman_detail pengiriman_detail_id_pengiriman_header_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengiriman_detail
    ADD CONSTRAINT pengiriman_detail_id_pengiriman_header_fkey FOREIGN KEY (id_pengiriman_header) REFERENCES public.pengiriman_header(id_pengiriman_header) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: pengiriman_header pengiriman_header_id_pemesanan_penjualan_header_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengiriman_header
    ADD CONSTRAINT pengiriman_header_id_pemesanan_penjualan_header_fkey FOREIGN KEY (id_pemesanan_penjualan_header) REFERENCES public.pemesanan_penjualan_header(id_pemesanan_penjualan_header) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: penjualan_tunai_detail penjualan_tunai_detail_id_item_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penjualan_tunai_detail
    ADD CONSTRAINT penjualan_tunai_detail_id_item_fkey FOREIGN KEY (id_item) REFERENCES public.item(id_item) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: penjualan_tunai_detail penjualan_tunai_detail_id_penjualan_tunai_header_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penjualan_tunai_detail
    ADD CONSTRAINT penjualan_tunai_detail_id_penjualan_tunai_header_fkey FOREIGN KEY (id_penjualan_tunai_header) REFERENCES public.penjualan_tunai_header(id_penjualan_tunai_header) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: penjualan_tunai_header penjualan_tunai_header_id_kas_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penjualan_tunai_header
    ADD CONSTRAINT penjualan_tunai_header_id_kas_fkey FOREIGN KEY (id_kas) REFERENCES public.kas(id_kas) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: penjualan_tunai_header penjualan_tunai_header_id_pelanggan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.penjualan_tunai_header
    ADD CONSTRAINT penjualan_tunai_header_id_pelanggan_fkey FOREIGN KEY (id_pelanggan) REFERENCES public.pelanggan(id_pelanggan) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: perolehan_aset_detail perolehan_aset_detail_id_aset_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.perolehan_aset_detail
    ADD CONSTRAINT perolehan_aset_detail_id_aset_fkey FOREIGN KEY (id_aset) REFERENCES public.aset(id_aset) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: perolehan_aset_detail perolehan_aset_detail_id_perolehan_aset_header_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.perolehan_aset_detail
    ADD CONSTRAINT perolehan_aset_detail_id_perolehan_aset_header_fkey FOREIGN KEY (id_perolehan_aset_header) REFERENCES public.perolehan_aset_header(id_perolehan_aset_header) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: perolehan_aset_header perolehan_aset_header_id_vendor_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.perolehan_aset_header
    ADD CONSTRAINT perolehan_aset_header_id_vendor_fkey FOREIGN KEY (id_vendor) REFERENCES public.vendor(id_vendor) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: persediaan persediaan_id_pembelian_tunai_detail_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.persediaan
    ADD CONSTRAINT persediaan_id_pembelian_tunai_detail_fkey FOREIGN KEY (id_pembelian_tunai_detail) REFERENCES public.pembelian_tunai_detail(id_pembelian_tunai_detail) ON UPDATE CASCADE ON DELETE CASCADE NOT VALID;


--
-- Name: persediaan persediaan_id_penerimaan_detail_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.persediaan
    ADD CONSTRAINT persediaan_id_penerimaan_detail_fkey FOREIGN KEY (id_penerimaan_detail) REFERENCES public.penerimaan_detail(id_penerimaan_detail) ON UPDATE CASCADE ON DELETE CASCADE NOT VALID;


--
-- Name: persediaan persediaan_id_produksi_detail_output_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.persediaan
    ADD CONSTRAINT persediaan_id_produksi_detail_output_fkey FOREIGN KEY (id_produksi_detail_output) REFERENCES public.produksi_detail_output(id_produksi_detail_output) ON UPDATE CASCADE ON DELETE CASCADE NOT VALID;


--
-- Name: produksi_detail_bhn_baku produksi_detail_bhn_baku_id_item_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_bhn_baku
    ADD CONSTRAINT produksi_detail_bhn_baku_id_item_fkey FOREIGN KEY (id_item) REFERENCES public.item(id_item) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: produksi_detail_bhn_baku produksi_detail_bhn_baku_id_produksi_header_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_bhn_baku
    ADD CONSTRAINT produksi_detail_bhn_baku_id_produksi_header_fkey FOREIGN KEY (id_produksi_header) REFERENCES public.produksi_header(id_produksi_header) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: produksi_detail_bop produksi_detail_bop_id_item_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_bop
    ADD CONSTRAINT produksi_detail_bop_id_item_fkey FOREIGN KEY (id_item) REFERENCES public.item(id_item) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: produksi_detail_bop produksi_detail_bop_id_produksi_header_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_bop
    ADD CONSTRAINT produksi_detail_bop_id_produksi_header_fkey FOREIGN KEY (id_produksi_header) REFERENCES public.produksi_header(id_produksi_header) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: produksi_detail_output produksi_detail_output_id_item_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_output
    ADD CONSTRAINT produksi_detail_output_id_item_fkey FOREIGN KEY (id_item) REFERENCES public.item(id_item) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: produksi_detail_output produksi_detail_output_id_produksi_header_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_output
    ADD CONSTRAINT produksi_detail_output_id_produksi_header_fkey FOREIGN KEY (id_produksi_header) REFERENCES public.produksi_header(id_produksi_header) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: produksi_detail_tenaga_kerja produksi_detail_tenaga_kerja_id_pekerja_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_tenaga_kerja
    ADD CONSTRAINT produksi_detail_tenaga_kerja_id_pekerja_fkey FOREIGN KEY (id_pekerja) REFERENCES public.pekerja(id_pekerja) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: produksi_detail_tenaga_kerja produksi_detail_tenaga_kerja_id_produksi_header_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produksi_detail_tenaga_kerja
    ADD CONSTRAINT produksi_detail_tenaga_kerja_id_produksi_header_fkey FOREIGN KEY (id_produksi_header) REFERENCES public.produksi_header(id_produksi_header) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: supplier supplier_id_akun_hutang_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.supplier
    ADD CONSTRAINT supplier_id_akun_hutang_fkey FOREIGN KEY (id_akun_hutang) REFERENCES public.akun(id_akun) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: supplier supplier_id_akun_uang_muka_pembelian_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.supplier
    ADD CONSTRAINT supplier_id_akun_uang_muka_pembelian_fkey FOREIGN KEY (id_akun_uang_muka_pembelian) REFERENCES public.akun(id_akun) ON UPDATE CASCADE ON DELETE RESTRICT NOT VALID;


--
-- Name: vendor vendor_id_akun_hutang_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vendor
    ADD CONSTRAINT vendor_id_akun_hutang_fkey FOREIGN KEY (id_akun_hutang) REFERENCES public.akun(id_akun) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- PostgreSQL database dump complete
--

\unrestrict 9Dcux9aqgbhsCZpfolG4qM98OJLH6IO6tMRhuaFZTe5szCEeG53zBadfN7MFoFm

