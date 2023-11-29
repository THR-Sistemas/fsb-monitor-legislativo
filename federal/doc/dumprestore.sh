#dump produção, restore local
mysqldump.exe federal --host=monitorlegislativo.com.br --user=root --password=1000sonhosreais --result-file=dump.sql --complete-insert --routines --verbose
#Remover definers do arquivo usando um editor.
mysql --host=localhost --user=root --password=Semaver13
drop database if exists federal;
create database federal;
use federal;
source dump.sql;
exit;

#PERIGO! PROJETO EM PRODUÇÃO! Processo inverso: dump local, restore produção
mysqldump.exe federal --host=localhost --user=root --password=Semaver13 --result-file=dump.sql --complete-insert --routines --verbose
#Remover definers do arquivo usando um editor.
mysql --host=monitorlegislativo.com.br --user=root --password=1000sonhosreais
drop database if exists federal;
create database federal;
use federal;
source dump.sql;
exit;
