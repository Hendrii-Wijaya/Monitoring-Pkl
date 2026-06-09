const db = require('../config/db');
const jwt = require('jsonwebtoken');

exports.login = async (req, res) => {
    const { username, password } = req.body;
    try {
        const [rows] = await db.execute('SELECT * FROM users WHERE username = ?', [username]);
        if (rows.length === 0) return res.status(404).json({ message: 'User tidak ditemukan' });

        const user = rows[0];
        const isMatch = password === user.password;
        if (!isMatch) return res.status(401).json({ message: 'Password salah' });

        const token = jwt.sign(
            { id: user.id, role: user.role, name: user.name },
            process.env.JWT_SECRET || 'secretkey',
            { expiresIn: '1d' }
        );

        res.json({ token, user: { id: user.id, name: user.name, role: user.role, jurusan: user.jurusan } });
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};

exports.register = async (req, res) => {
    const { name, username, password, jurusan, company_name, address } = req.body;

    try {
        // Cek apakah username sudah ada
        const [existing] = await db.execute('SELECT id FROM users WHERE username = ?', [username]);
        if (existing.length > 0) {
            return res.status(400).json({ message: 'Username sudah dipakai, coba yang lain.' });
        }

        // Buat user baru
        const [result] = await db.execute(
            'INSERT INTO users (name, username, password, role, jurusan) VALUES (?, ?, ?, "siswa", ?)',
            [name, username, password, jurusan]
        );

        const userId = result.insertId;

        // Simpan data magang
        if (company_name && address) {
            await db.execute(
                'INSERT INTO internships (user_id, company_name, address, status) VALUES (?, ?, ?, "approved")',
                [userId, company_name, address]
            );
        }

        res.status(201).json({ message: 'Akun berhasil dibuat! Silakan login.' });
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};

exports.setupProfile = async (req, res) => {
    const { jurusan, company_name, address } = req.body;
    const userId = req.user.id;

    try {
        await db.execute('UPDATE users SET jurusan = ? WHERE id = ?', [jurusan, userId]);
        
        const [existing] = await db.execute('SELECT * FROM internships WHERE user_id = ?', [userId]);
        if (existing.length > 0) {
            await db.execute('UPDATE internships SET company_name = ?, address = ? WHERE user_id = ?', [company_name, address, userId]);
        } else {
            await db.execute('INSERT INTO internships (user_id, company_name, address, status) VALUES (?, ?, ?, "approved")', [userId, company_name, address]);
        }

        res.json({ message: 'Profile updated successfully' });
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};
