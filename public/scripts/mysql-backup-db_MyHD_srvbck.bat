@echo off

:: make sure to change the settings from line 4-9
set dbUser=root
set dbPassword="6cCSmT8bWYzDu4J4"
::set backupDir="D:/BACKUP_DB/MYHD"

set backupDir2="\\ftpback-rbx4-145.ovh.net\ns3045789.ip-5-39-64.eu\BCK_SQL\MyHD"
::echo "backupDir2="%backupDir2%
set mysqldump="C:\xampp\mysql\bin\mysqldump.exe"
set mysqlDataDir="C:\xampp\mysql\data"
set zip="C:\Program Files\7-Zip\7z.exe"

set baseName="db_myhd"

:: get date
for /F "tokens=1-4 delims=/ " %%i in ('date /t') do (
	set dd=%%i
	set mm=%%j
	set yy=%%k
)

if %mm%==01 set Month="Jan"
if %mm%==02 set Month="Feb"
if %mm%==03 set Month="Mar"
if %mm%==04 set Month="Apr"
if %mm%==05 set Month="May"
if %mm%==06 set Month="Jun"
if %mm%==07 set Month="Jul"
if %mm%==08 set Month="Aug"
if %mm%==09 set Month="Sep"
if %mm%==10 set Month="Oct"
if %mm%==11 set Month="Nov"
if %mm%==12 set Month="Dec"

set dirName=%dd%_%Month%_%yy%
set fileSuffix=%dd%-%Month%-%yy%

:: remove echo here if you like
echo "dirName"="%dirName%"
::pause > nul
:: switch to the "data" folder
pushd "%mysqlDataDir%"

:: create backup folder if it doesn't exist
if not exist %backupDir2%\%dirName%\   mkdir %backupDir2%\%dirName%
::echo "dirName"="%backupDir2%\%dirName%"
::if not exist %backupDir%\%dirName%\   mkdir %backupDir%\%dirName%


:: iterate over the folder structure in the "data" folder to get the databases
for /d %%f in (*) do (
	if "%%f"==%baseName% (
	:: remove echo here if you like
	echo processing folder "%%f"
	%mysqldump% --host="localhost" --user=%dbUser% --password=%dbPassword% --single-transaction --add-drop-table --databases %%f > %backupDir2%\%dirName%\%%f.sql
	%zip% a -tgzip %backupDir2%\%dirName%\%fileSuffix%_%%f.sql.gz %backupDir2%\%dirName%\%%f.sql
::	copy %backupDir%\%dirName%\%fileSuffix%_%%f.sql.gz %backupDir2%\%dirName%\%fileSuffix%_%%f.sql.gz
::	del %backupDir%\%dirName%\%%f.sql
	)
)
popd