const db = require('../config/db');

exports.handleMessage = async (req, res) => {
    const { message } = req.body;
    const lowerMsg = message.toLowerCase();
    
    let reply = "Maaf, saya tidak mengerti. Coba tanyakan 'berapa siswa magang' atau 'siapa yang telat hari ini'.";

    try {
        if (lowerMsg.includes('berapa siswa') || lowerMsg.includes('total siswa')) {
            const [rows] = await db.execute('SELECT COUNT(*) as total FROM users WHERE role = "siswa"');
            reply = `Ada ${rows[0].total} siswa yang sedang magang.`;
        } 
        else if (lowerMsg.includes('siapa yang telat') || lowerMsg.includes('siswa telat')) {
            const [rows] = await db.execute('SELECT u.name FROM attendances a JOIN users u ON a.user_id = u.id WHERE a.status = "telat" AND DATE(a.created_at) = CURDATE()');
            if (rows.length > 0) {
                const names = rows.map(r => r.name).join(', ');
                reply = `Siswa yang telat hari ini: ${names}`;
            } else {
                reply = `Tidak ada siswa yang telat hari ini.`;
            }
        }

        res.json({ reply });
    } catch (error) {
        res.status(500).json({ error: error.message });
    }
};
