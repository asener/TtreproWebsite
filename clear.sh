rm -rf pub/static/*
echo "pub/static icerigi silindi" 
rm -rf generated/*
echo "generated/ icerigi silindi" 
php bin/magento setup:upgrade
php bin/magento setup:di:compile

php bin/magento setup:static-content:deploy -f

chmod -R 777 pub/static
chmod -R 777 pub/static/*
echo "pub/static klasörü paylasimi 777 yapildi"
chown www pub/static/*
chown www pub/static
echo "pub/static klasör ownership degistirildi"


chmod -R 777 var/cache
chmod -R 777 var/cache/*
echo "var/cache klasörü paylasimi 777 yapildi"
chown www var/cache
chown www var/cache/*
echo "var/cache klasör ownership degistirildi"


chmod -R 777 generated
chmod -R 777 generated/*
echo "generated klasörü paylasimi 777 yapildi"
chown www generated
chown www generated/*
echo "generated klasör ownership degistirildi"
#chown -R user:www pub/static/*

#chmod 777 -R var/ generated/ pub/


chown -R www:www . && \
find . -type f -exec chmod 644 {} \; && \
find . -type d -exec chmod 755 {} \; && \
chmod -R 775 var pub/static pub/media generated app/etc && \
chmod 775 bin/magento



php bin/magento cache:clean
php bin/magento cache:flush