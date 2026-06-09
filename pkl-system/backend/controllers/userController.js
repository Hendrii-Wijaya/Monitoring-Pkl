const db = require('../config/db');

exports.getStudents = async (req, res) => {
    try {
        const query = `
            SELECT u.id, u.name, u.username, u.jurusan, i.company_name, i.address 
            FROM users u 
            LEFT JOIN internships i ON u.id = i.user_id 
            WHERE u.role = 'siswa'
            ORDER BY u.name ASC
        `;
        const [rows] = await db.execute(query);
        res.json(rows);
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};

exports.getProfile = async (req, res) => {
    try {
        const userId = req.user.id;
        const [userRows] = await db.execute('SELECT id, name, username, jurusan FROM users WHERE id = ?', [userId]);
        const [internRows] = await db.execute('SELECT company_name, address FROM internships WHERE user_id = ?', [userId]);
        
        const user = userRows[0];
        const internship = internRows.length > 0 ? internRows[0] : null;

        res.json({
            ...user,
            isProfileComplete: !!(user.jurusan && internship),
            internship
        });
    } catch (error) {
        res.status(500).json({ message: error.message });
    }
};
