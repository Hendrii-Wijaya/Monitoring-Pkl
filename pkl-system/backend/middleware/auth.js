const jwt = require('jsonwebtoken');

const verifyToken = (req, res, next) => {
    const token = req.headers['authorization'];
    if (!token) return res.status(403).json({ message: 'No token provided' });

    const bearer = token.split(' ')[1];
    jwt.verify(bearer, process.env.JWT_SECRET || 'secretkey', (err, decoded) => {
        if (err) return res.status(401).json({ message: 'Unauthorized' });
        req.user = decoded;
        next();
    });
};

const verifyRole = (role) => {
    return (req, res, next) => {
        if (req.user.role !== role) {
            return res.status(403).json({ message: `Require ${role} Role` });
        }
        next();
    };
};

module.exports = { verifyToken, verifyRole };
