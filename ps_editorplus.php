<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

class Ps_EditorPlus extends Module
{
    const ENABLE_KEY = 'PS_EDITORPLUS_ENABLE';
    const SCOPE_KEY  = 'PS_EDITORPLUS_SCOPE';

    public function __construct()
    {
        $this->name            = 'ps_editorplus';
        $this->tab             = 'administration';
        $this->version         = '1.1.0';
        $this->author          = 'Cristian Saqueta Melo';
        $this->need_instance   = 0;
        $this->ps_versions_compliancy = ['min' => '8.2.0', 'max' => _PS_VERSION_];

        parent::__construct();

        $this->displayName = $this->l('Editor Plus');
        $this->description = $this->l('Agrega fontselect, fontsizeselect y estilos extra a TinyMCE.');
    }

    public function install()
    {
        return parent::install()
            && Configuration::updateValue(self::ENABLE_KEY, 1)
            && Configuration::updateValue(self::SCOPE_KEY, 'cms_only')
            && $this->registerHook('actionAdminControllerSetMedia');
    }

    public function uninstall()
    {
        Configuration::deleteByName(self::ENABLE_KEY);
        Configuration::deleteByName(self::SCOPE_KEY);
        return parent::uninstall();
    }

    /**
     * Formulario de configuración
     */
    public function getContent()
    {
        $output = '';
        if (Tools::isSubmit('submitPsEditorPlus')) {
            $enable = (int)Tools::getValue(self::ENABLE_KEY);
            $scope  = Tools::getValue(self::SCOPE_KEY);
            Configuration::updateValue(self::ENABLE_KEY, $enable);
            Configuration::updateValue(self::SCOPE_KEY,  $scope);
            $output .= $this->displayConfirmation($this->l('Configuración guardada'));
        }
        return $output . $this->renderForm();
    }

    protected function renderForm()
    {
        $default_lang = (int)$this->context->language->id;

        $fields_form = [[
            'form' => [
                'legend' => [
                    'title' => $this->l('Ajustes de Editor Plus'),
                    'icon'  => 'icon-cogs',
                ],
                'input' => [
                    [
                        'type'    => 'switch',
                        'label'   => $this->l('Habilitar funcionalidades extra'),
                        'name'    => self::ENABLE_KEY,
                        'is_bool' => true,
                        'values'  => [
                            ['id' => 'enable_on',  'value' => 1, 'label' => $this->l('Sí')],
                            ['id' => 'enable_off', 'value' => 0, 'label' => $this->l('No')],
                        ],
                    ],
                    [
                        'type'    => 'select',
                        'label'   => $this->l('Ámbito de aplicación'),
                        'name'    => self::SCOPE_KEY,
                        'desc'    => $this->l('Elige dónde se deben cargar los plugins extra'),
                        'options' => [
                            'query' => [
                                ['id' => 'cms_only', 'name' => $this->l('Solo páginas CMS')],
                                ['id' => 'all',      'name' => $this->l('Todos los editores')],
                            ],
                            'id'   => 'id',
                            'name' => 'name',
                        ],
                    ],
                ],
                'submit' => [
                    'title' => $this->l('Guardar'),
                ],
            ],
        ]];

        $helper = new HelperForm();
        $helper->module        = $this;
        $helper->name_controller = $this->name;
        $helper->token         = Tools::getAdminTokenLite('AdminModules');
        $helper->currentIndex  = AdminController::$currentIndex . '&configure=' . $this->name;
        $helper->default_form_language = $default_lang;
        $helper->allow_employee_form_lang = $default_lang;
        $helper->title         = $this->displayName;
        $helper->show_cancel_button = false;
        $helper->fields_value  = [
            self::ENABLE_KEY => Configuration::get(self::ENABLE_KEY),
            self::SCOPE_KEY  => Configuration::get(self::SCOPE_KEY),
        ];

        return $helper->generateForm($fields_form);
    }

    /**
     * Hook para inyectar JS/CSS en el BO
     */
    public function hookActionAdminControllerSetMedia($params)
    {
        // Solo si está habilitado
        if (!(bool)Configuration::get(self::ENABLE_KEY)) {
            return;
        }

        // Comprobar ámbito
        $scope      = Configuration::get(self::SCOPE_KEY);
        $controller = $this->context->controller;
        if ($scope === 'cms_only' && $controller->controller_name !== 'AdminCms') {
            return;
        }

        $controller->addCSS($this->_path . 'views/css/editor-plus.css');
        $controller->addJS($this->_path . 'views/js/editor-plus.js');
    }
}
