@echo off
setlocal
set PGPASSWORD=postgres
"C:\Program Files\PostgreSQL\15\bin\psql.exe" -U postgres -d postgres -c "SELECT current_user, current_database();"
endlocal
