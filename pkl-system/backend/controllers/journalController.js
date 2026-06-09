const db = require('../config/db');

exports.createJournal = async (req, res) => {
    const { activity } = req.body;
    const photo = req.file ? req.file.filename : null;
    const userId = req.user.id;

    try {
        await db.execute(
            'INSERT INTO journals (user_id, activity, photo, status, created_at) VALUES (?, ?, ?, "pending", NOW())',
            [userId, activity, photo]
        );
        res.status(201).json({ message: 'Journal submitted successfully' });
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};

exports.getJournals = async (req, res) => {
    try {
        let query = 'SELECT j.*, u.name as student_name FROM journals j JOIN users u ON j.user_id = u.id';
        const params = [];
        if (req.user.role === 'siswa') {
            query += ' WHERE j.user_id = ?';
            params.push(req.user.id);
        }
        query += ' ORDER BY j.created_at DESC';
        const [rows] = await db.execute(query, params);
        res.json(rows);
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};

exports.updateStatus = async (req, res) => {
    const { id } = req.params;
    const { status, comment } = req.body;
    try {
        await db.execute(
            'UPDATE journals SET status = ?, teacher_comment = ? WHERE id = ?',
            [status, comment || null, id]
        );
        res.json({ message: 'Journal status updated' });
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};
