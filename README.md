# Websites.Mirta


## Develop

### Prerequisites
* node
* npm

``` bash
cd ./src/assembly
npm install
```


## Deploy Instructoins

### Download repo

``` bash
git clone https://github.com/egor20vv/Websites.Mirta.git
```

### Set secrets

1. You need to open the file **/src/config.php**
2. Set up variables:

``` php
// Dumper
define('DUMPER_URL', '<<dumper_host>>:<<dumper_port>>/api/v1/create_application');
define('DUMPER_SECRET_KEY', '<<dumper-secret-key>>');
define('DUMPER_DB_SECRET_KEY', '<<dumper-db-secret-key>>');

// Google sheets
define('GOOGLE_SHEETS_API_KEY', '<<google-sheets-api-key>>');
```

### Deploy to server
Transfer everything in the src folder to the server

``` bash
scp -r ./src/* <<remote_host>>:<<remote_dir>>
```






