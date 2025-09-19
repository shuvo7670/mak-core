<?php

class MAK_CORE_Repeater_Control extends \Elementor\Widget_Base {

	public function get_name() {
		return 'mak_core_repeater_control';
	}

	public function get_title() {
		return esc_html__( 'MAK Repeater Control', 'elementor-addon' );
	}

	public function get_icon() {
		return 'eicon-heading';
	}

	public function get_categories() {
		return [ 'basic' ];
	}

	protected function register_controls() {
        $this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Content', 'textdomain' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

        $this->add_control(
			'pricing_list',
			[
				'label' => esc_html__( 'Repeater List', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => [
					[
						'name' => 'price_title',
						'label' => esc_html__( 'Title', 'textdomain' ),
						'type' => \Elementor\Controls_Manager::TEXT,
						'default' => esc_html__( 'GOLD' , 'textdomain' ),
						'label_block' => true,
					],
					[
						'name' => 'price_sub_title',
						'label' => esc_html__( 'Sub Title', 'textdomain' ),
						'type' => \Elementor\Controls_Manager::TEXTAREA,
						'default' => esc_html__( 'List Content' , 'textdomain' ),
					],
					[
						'name' => 'price_price',
						'label' => esc_html__( 'Price', 'textdomain' ),
						'type' => \Elementor\Controls_Manager::NUMBER,
						'default' => esc_html__( '270' , 'textdomain' ),
					],
					[
						'name' => 'button_url',
						'label' => esc_html__( 'Button URL', 'textdomain' ),
						'type' => \Elementor\Controls_Manager::URL,
                        'default' => [
                            'url' => '#',
                            'is_external' => true,
                            'nofollow' => true,
                            // 'custom_attributes' => '',
                        ],
					],
				],
				'title_field' => '{{{ price_title }}}',
			]
		);

        $this->end_controls_section();
	}

	protected function render() {
        $settings = $this->get_settings_for_display();
        $pricing_list = $settings['pricing_list'];
        ?>
        <div class="ppwa-root">
            <section class="pricing-section container">

                <!-- Pricing Cards Row -->
                <div class="plans-row mt-4">
                    <?php foreach( $pricing_list as $price ) : ?>
                        <div class="plan-card" id="goldCard">
                            <div class="plan-title"><?php echo $price['price_title'] ?></div>
                            <p class="text-muted"><?php echo $price['price_sub_title'] ?></p>
                            <div class="price" id="goldPrice">$<?php echo $price['price_price'] ?></div>
                            <p class="text-muted" id="goldDesc">Per quarter / Billed annually</p>
                            <a target="<?php echo $price['button_url']['is_external'] == 'on' ? '_blank' : '' ?>" href="<?php echo $price['button_url']['url'] ?>" class="purchase-btn item-1" id="link-gold">PURCHASE PLAN</a>
                            <ul class="features">
                                <li>✔ 4 Seasonal Maintenance Inspections and Light Repair Work Per Year</li>
                                <li>✔ Free AP Whole Home Assessment & Report ($350 Value)</li>
                                <li>✔ Discounted Home Supplies</li>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>

        <style>
        /* Preserved original styles with improved responsive behavior */
        .ppwa-root { font-family: Arial, sans-serif; }
        .ppwa-root .pricing-section { padding: 40px 12px; text-align: center; }
        .ppwa-root .toggle-btn .btn { border-radius: 0; font-weight: bold; padding: 10px 18px; }
        .ppwa-root .toggle-btn .btn.active { background: black; color: #fff; }
        .ppwa-root .plan-card {
        background: #c4f29a; border-radius: 8px; padding: 20px 16px;
        text-align: left; box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        transition: transform 0.18s ease-in-out; min-width: 260px; max-width: 380px;
        flex: 0 0 auto;
        }
        .ppwa-root .plan-card:hover { transform: translateY(-6px); }
        .ppwa-root .plan-title { font-size: 18px; font-weight: 700; margin-bottom: 8px; }
        .ppwa-root .price { font-size: 28px; font-weight: 800; margin: 12px 0; }
        .ppwa-root .purchase-btn {
        background: #fff; border: none; width: 100%; padding: 10px;
        font-weight: bold; text-align: center; margin-bottom: 14px; display: block; border-radius:6px;
        }
        .ppwa-root .most-popular { position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: #d9534f; color: #fff; padding:3px 10px; border-radius:4px; font-size:12px; }
        .ppwa-root .plan-wrapper { position: relative; flex: 0 0 auto; min-width: 260px; max-width: 380px; }
        .ppwa-root .features { font-size: 14px; margin-top: 10px; padding-left: 18px; text-align: left; }
        .ppwa-root .features li { margin-bottom: 8px; line-height: 1.35; }
        .ppwa-root .slider-container { margin: 28px 0 18px; }
        .ppwa-root .slider-labels { display: flex; justify-content: space-between; font-size: 13px; margin-top: 8px; gap: 8px; flex-wrap: wrap; }
        .ppwa-root .plans-row { display: flex; gap: 18px; justify-content: center; overflow-x: auto; padding-bottom: 8px; -webkit-overflow-scrolling: touch; }
        .ppwa-root .plans-row::-webkit-scrollbar { height: 8px; }
        .ppwa-root .plans-row::-webkit-scrollbar-thumb { background: #888; border-radius: 4px; }
        @media (max-width: 991px) {
        .ppwa-root .plans-row { flex-wrap: wrap; justify-content: center; }
        .ppwa-root .plan-card, .ppwa-root .plan-wrapper { flex: 1 1 100%; max-width: 100%; }
        .ppwa-root .slider-labels { font-size: 12px; }
        }
        @media (max-width: 576px) {
        .ppwa-root .pricing-section { padding: 18px 8px; }
        .ppwa-root .plan-title { font-size: 16px; text-align:center; }
        .ppwa-root .price { font-size: 22px; text-align:center; }
        .ppwa-root .purchase-btn { font-size: 14px; padding: 10px; margin: 12px auto; max-width: 220px; border-radius:8px; }
        .ppwa-root .features { font-size: 13px; padding-left: 12px; }
        .ppwa-root .slider-labels { gap:6px; font-size:11px; }
        .ppwa-root .plans-row { gap:12px; }
        }
        </style>
        <?php 
	}

}