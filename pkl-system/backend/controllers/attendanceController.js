const db = require('../config/db');

exports.checkIn = async (req, res) => {
    const userId = req.user.id;
    
    try {
        // Ambil alamat dari profile internship siswa
        const [internRows] = await db.execute('SELECT address FROM internships WHERE user_id = ?', [userId]);
        if (internRows.length === 0) {
            return res.status(400).json({ message: 'Lengkapi profil magang terlebih dahulu.' });
        }

        const address = internRows[0].address;
        const status = 'hadir'; // Dummy logic for now

        await db.execute(
            'INSERT INTO attendances (user_id, type, location_address, status, created_at) VALUES (?, "check_in", ?, ?, NOW())',
            [userId, address, status]
        );
        res.status(201).json({ message: 'Check-in successful', status, address });
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};

exports.getAttendances = async (req, res) => {
    try {
        let query = 'SELECT a.*, u.name as student_name FROM attendances a JOIN users u ON a.user_id = u.id';
        const params = [];
        if (req.user.role === 'siswa') {
            query += ' WHERE a.user_id = ?';
            params.push(req.user.id);
        }
        query += ' ORDER BY a.created_at DESC';
        const [rows] = await db.execute(query, params);
        res.json(rows);
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};
