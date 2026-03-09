<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

use PrestaShop\PrestaShop\Core\Product\ProductExtraContent;

class BrandRule extends Module
{
    public function __construct()
    {
        $this->name = 'brandrule';
        $this->version = '1.0.0';
        $this->author = 'Argo Pent';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = [
            'min' => '8.0.0.0',
            'max' => '8.99.99',
        ];
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Brand rule', 'admin');

        $this->confirmUninstall = $this->l('Are you sure you want to uninstall?', 'admin');

        if (!Configuration::get('BRANDRULE')) {
            $this->warning = $this->l('No name provided', 'admin');
        }
    }

    public function install()
    {
        return (
            parent::install() &&
            $this->registerHook('displayProductExtraContent')
            && Configuration::updateValue('BRANDRULE_NAME', 'Brand rule')
        );
    }

    public function uninstall()
    {
        return (
            parent::uninstall()
            && Configuration::deleteByName('BRANDRULE_NAME')
        );
    }

    public function hookDisplayProductExtraContent($params)
    {
        $id_product = (int) Tools::getValue('id_product');
        if (!$id_product) {
            return;
        }

        if ($id_product != 907) {
            return [];
        }

        $manufacturer = new Manufacturer((int) $this->getManufacturerIdByProductId($id_product), $this->context->language->id);

        if (!isset($manufacturer)) {
            return [];
        }

        $manuf_description = $manufacturer->description;
        $manuf_name = $manufacturer->name;
        $manuf_shortdesc = $manufacturer->short_description;

        $content = "<h1>" . $manuf_name . "</h1><br>" . $manuf_shortdesc . "<br>" . $manuf_description;

        $extra_content = new ProductExtraContent();
        $extra_content->setTitle($this->l('Brand', 'front office'));
        $extra_content->setContent($content);

        return [$extra_content];
    }

    public static function getManufacturerIdByProductId($id_product)
    {
        $query = 'SELECT `id_manufacturer` FROM `' . _DB_PREFIX_ . 'product`
            WHERE `id_product` = ' . (int) $id_product;

        return Db::getInstance()->getValue($query);
    }
}
