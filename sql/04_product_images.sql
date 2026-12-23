-- 04_product_images.sql
-- Gives each of the 14 sample products its picture (files are in images/products/).
-- Products with other names are not touched: add their pictures in Admin > Products > Edit.
UPDATE `product` SET `ImageURL` = 'images/products/ikan-kembung.svg' WHERE `ProductName` = 'Ikan Kembung';
UPDATE `product` SET `ImageURL` = 'images/products/whole-chicken.svg' WHERE `ProductName` = 'Whole Chicken';
UPDATE `product` SET `ImageURL` = 'images/products/organic-chicken.svg' WHERE `ProductName` = 'Organic Chicken';
UPDATE `product` SET `ImageURL` = 'images/products/udang-putih.svg' WHERE `ProductName` = 'Udang Putih';
UPDATE `product` SET `ImageURL` = 'images/products/kangkung.svg' WHERE `ProductName` = 'Kangkung';
UPDATE `product` SET `ImageURL` = 'images/products/sawi.svg' WHERE `ProductName` = 'Sawi';
UPDATE `product` SET `ImageURL` = 'images/products/tomato.svg' WHERE `ProductName` = 'Tomato';
UPDATE `product` SET `ImageURL` = 'images/products/cili-merah.svg' WHERE `ProductName` = 'Cili Merah';
UPDATE `product` SET `ImageURL` = 'images/products/kuih-lapis.svg' WHERE `ProductName` = 'Kuih Lapis';
UPDATE `product` SET `ImageURL` = 'images/products/karipap.svg' WHERE `ProductName` = 'Karipap';
UPDATE `product` SET `ImageURL` = 'images/products/nasi-lemak-bungkus.svg' WHERE `ProductName` = 'Nasi Lemak Bungkus';
UPDATE `product` SET `ImageURL` = 'images/products/cooking-oil-1kg.svg' WHERE `ProductName` = 'Cooking Oil 1kg';
UPDATE `product` SET `ImageURL` = 'images/products/rice-5kg.svg' WHERE `ProductName` = 'Rice 5kg';
UPDATE `product` SET `ImageURL` = 'images/products/eggs-grade-a.svg' WHERE `ProductName` = 'Eggs Grade A';
