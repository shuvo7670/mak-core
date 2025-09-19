<?php

class MAK_CORE_Heading_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'mak_core_heading_widget';
	}

	public function get_title() {
		return esc_html__( 'MAK Heading Widget', 'elementor-addon' );
	}

	public function get_icon() {
		return 'eicon-heading';
	}

	public function get_categories() {
		return [ 'basic' ];
	}

	public function get_keywords() {
		return [ 'mak', 'heading' ];
	}

	protected function register_controls() {

		// Content Tab Start
		$this->start_controls_section(
			'mak_heading_section',
			[
				'label' => esc_html__( 'MAK Heading', 'elementor-addon' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'mak_title',
			[
				'label'   => esc_html__( 'Title', 'elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'This is a sample heading from MAK Core', 'elementor-addon' ),
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'mak_subtitle_section',
			[
				'label' => esc_html__( 'MAK Sub Title', 'elementor-addon' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_subtitle',
			[
				'label' => esc_html__( 'Show Sub Title', 'textdomain' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'textdomain' ),
				'label_off'    => esc_html__( 'Hide', 'textdomain' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		// Popover Border
		$this->add_control(
			'subtitle_popover',
			[
				'label' => esc_html__( 'Sub Title Popover', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::POPOVER_TOGGLE,
				'label_off' => esc_html__( 'Default', 'textdomain' ),
				'label_on' => esc_html__( 'Custom', 'textdomain' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);
		$this->start_popover();

		$this->add_control(
			'mak_subtitle',
			[
				'label'   => esc_html__( 'Sub Title', 'elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'This is a sample Sub Title', 'elementor-addon' ),
			]
		);
		$this->add_control(
			'mak_subtitle',
			[
				'label'   => esc_html__( 'Sub Title', 'elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'This is a sample Sub Title', 'elementor-addon' ),
			]
		);

		$this->end_popover();

		// End Popover Border

		$this->end_controls_section();


		// Content Tab End


		// Style Tab Start

		$this->start_controls_section(
			'mak_title_style',
			[
				'label' => esc_html__( 'Title', 'elementor-addon' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		
		$this->add_control(
			'mak_title_color',
			[
				'label' => esc_html__( 'Title Color', 'elementor-addon' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} h2' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .mak-heading',
			]
		);

		$this->add_control(
			'title_wrapper_padding',
			[
				'label' => esc_html__( 'Wrapper Padding', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'default' => [
					'top'      => 2,
					'right'    => 0,
					'bottom'   => 2,
					'left'     => 0,
					'unit'     => 'em',
					'isLinked' => false,
				],
				'selectors' => [
					'{{WRAPPER}} .mak-heading-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'title_wrapper_border_radius',
			[
				'label' => esc_html__( 'Wrapper Border Radius', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'default' => [
					'top'      => 0,
					'right'    => 0,
					'bottom'   => 0,
					'left'     => 0,
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors' => [
					'{{WRAPPER}} .mak-heading-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		// $this->add_group_control(
		// 	\Elementor\Group_Control_Background::get_type(),
		// 	[
		// 		'name' => 'background',
		// 		'types' => [ 'classic', 'gradient' ],
		// 		'selector' => '{{WRAPPER}} h2',
		// 	]
		// );
		
		$this->add_control(
			'mak_subtitle_color',
			[
				'label' => esc_html__( 'Sub Title Color', 'elementor-addon' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} span' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();

	}

	protected function render() {
		$settings      = $this->get_settings_for_display();
		$heading       = $settings['mak_title'];
		$subtitle      = $settings['mak_subtitle'];
		$show_subtitle = $settings['show_subtitle'];
		?>
			<div class="mak-heading-wrapper">
				<h2 class="mak-heading"><?php echo $heading ?></h2>
				<?php if( $show_subtitle == 'yes' ) : ?>
					<span><?php echo $subtitle ?></span>
				<?php endif; ?>
			</div>
			<style>
				.mak-heading-wrapper {
					border: 2px solid #000;
				}
			</style>
		<?php
	}

}