PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS mahasiswa (
    id INTEGER PRIMARY KEY,
    nrp TEXT NOT NULL UNIQUE CHECK (length(nrp) = 10),
    nama TEXT NOT NULL,
    prodi TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS mata_kuliah (
    kode TEXT PRIMARY KEY,
    nama TEXT NOT NULL,
    sks INTEGER NOT NULL CHECK (sks > 0)
);
CREATE TABLE IF NOT EXISTS krs (
    mahasiswa_id INTEGER NOT NULL REFERENCES mahasiswa(id) ON DELETE CASCADE,
    mata_kuliah_kode TEXT NOT NULL REFERENCES mata_kuliah(kode),
    semester TEXT NOT NULL,
    PRIMARY KEY (mahasiswa_id, mata_kuliah_kode, semester)
);
PRAGMA user_version = 1;