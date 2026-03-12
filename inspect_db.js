
const Database = require('better-sqlite3');
const path = require('path');

const dbPath = path.resolve(__dirname, 'payload.db');
const db = new Database(dbPath);

try {
    const tables = db.prepare("SELECT name FROM sqlite_master WHERE type='table'").all();
    console.log('Tables in database:');
    tables.forEach(table => console.log(`- ${table.name}`));
    
    // Check if attendance or timetable exist
    const attendanceExists = db.prepare("SELECT name FROM sqlite_master WHERE type='table' AND name='attendance'").get();
    const timetableExists = db.prepare("SELECT name FROM sqlite_master WHERE type='table' AND name='timetable'").get();
    
    console.log('\nExistence Check:');
    console.log(`- attendance: ${attendanceExists ? 'EXISTS' : 'MISSING'}`);
    console.log(`- timetable: ${timetableExists ? 'EXISTS' : 'MISSING'}`);
    
} catch (err) {
    console.error('Error inspecting database:', err);
} finally {
    db.close();
}
