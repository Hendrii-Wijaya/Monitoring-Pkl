const express = require('express');
const router = express.Router();
const authController = require('../controllers/authController');
const userController = require('../controllers/userController');
const attendanceController = require('../controllers/attendanceController');
const journalController = require('../controllers/journalController');
const chatbotController = require('../controllers/chatbotController');
const { verifyToken, verifyRole } = require('../middleware/auth');
const upload = require('../middleware/upload');

// Auth & User Profile
router.post('/login', authController.login);
router.post('/register', authController.register);
router.post('/profile/setup', verifyToken, verifyRole('siswa'), authController.setupProfile);
router.get('/profile', verifyToken, userController.getProfile);
router.get('/students', verifyToken, verifyRole('guru'), userController.getStudents);

// Attendance
router.post('/attendance/checkin', verifyToken, attendanceController.checkIn);
router.get('/attendance', verifyToken, attendanceController.getAttendances);

// Journals
router.post('/journals', verifyToken, upload.single('photo'), journalController.createJournal);
router.get('/journals', verifyToken, journalController.getJournals);
router.put('/journals/:id/status', verifyToken, verifyRole('guru'), journalController.updateStatus);

// Chatbot
router.post('/chatbot', verifyToken, verifyRole('guru'), chatbotController.handleMessage);

module.exports = router;
