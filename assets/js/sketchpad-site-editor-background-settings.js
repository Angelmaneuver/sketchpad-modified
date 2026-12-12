( function ( wp, settings ) {
	const { registerPlugin } = wp.plugins;
	const { PluginSidebar, PluginSidebarMoreMenuItem } = wp.editor;
	const { Button, ColorPalette, Notice, Popover, ToggleControl } = wp.components;
	const { createElement, Fragment, useState } = wp.element;
	const { apiFetch } = wp;
	const sidebarIcon = createElement(
		'svg',
		{
			'aria-hidden': true,
			fill: 'currentColor',
			height: 24,
			viewBox: settings.editorBackground.icon.viewBox,
			width: 24,
		},
		settings.editorBackground.icon.paths.map( ( path, index ) => createElement( 'path', { key: index, d: path } ) )
	);

	function getPreviewTextColor( hexColor ) {
		const hex = hexColor.replace( '#', '' );
		const normalizedHex = 3 === hex.length
			? hex.replace( /./g, ( character ) => character + character )
			: hex;

		if ( ! /^[\da-f]{6}$/i.test( normalizedHex ) ) {
			return '#1e1e1e';
		}

		const red = parseInt( normalizedHex.slice( 0, 2 ), 16 );
		const green = parseInt( normalizedHex.slice( 2, 4 ), 16 );
		const blue = parseInt( normalizedHex.slice( 4, 6 ), 16 );

		return ( red * 299 + green * 587 + blue * 114 ) / 1000 >= 150 ? '#1e1e1e' : '#ffffff';
	}

	function getColorName( palettes, color ) {
		for ( const palette of palettes ) {
			const selectedColor = palette.colors.find( ( preset ) => preset.color.toLowerCase() === color.toLowerCase() );
			if ( selectedColor ) {
				return selectedColor.name;
			}
		}

		return color;
	}

	function translateTransparentPreset( palette ) {
		const presets = palette.map( ( preset ) => (
			'transparent' === preset.color.toLowerCase()
				? { ...preset, name: settings.labels.transparent }
				: preset
		) );

		if ( presets.some( ( preset ) => 'transparent' === preset.color.toLowerCase() ) ) {
			return presets;
		}

		return presets.concat( {
			name: settings.labels.transparent,
			slug: 'sketchpad-transparent',
			color: 'transparent',
		} );
	}

	function PostEditorBackgroundSettings() {
		const { editorBackground } = settings;
		const [ themePalette, defaultPalette ] = wp.blockEditor.useSettings(
			'color.palette.theme',
			'color.palette.default'
		);
		const [ enabled, setEnabled ] = useState( editorBackground.enabled );
		const [ color, setColor ] = useState( editorBackground.color );
		const [ saving, setSaving ] = useState( false );
		const [ notice, setNotice ] = useState( null );
		const [ isColorPickerOpen, setIsColorPickerOpen ] = useState( false );
		const palettes = [
			{ name: settings.labels.theme, colors: translateTransparentPreset( themePalette || [] ) },
		];

		if ( defaultPalette && defaultPalette.length ) {
			palettes.push( {
				name: settings.labels.default,
				colors: translateTransparentPreset( defaultPalette ),
			} );
		}

		function saveSettings() {
			setSaving( true );
			setNotice( null );

			apiFetch( {
				path: editorBackground.path,
				method: 'POST',
				data: { enabled, color },
			} )
				.then( () => setNotice( { status: 'success', message: settings.labels.saved } ) )
				.catch( ( error ) => setNotice( {
					status: 'error',
					message: error.message || settings.labels.error,
				} ) )
				.finally( () => setSaving( false ) );
		}

		return createElement(
			Fragment,
			null,
			createElement(
				PluginSidebarMoreMenuItem,
				{
					target: 'sketchpad-post-editor-background',
					icon: sidebarIcon,
				},
				editorBackground.labels.menu
			),
			createElement(
				PluginSidebar,
				{
					name: 'sketchpad-post-editor-background',
					title: editorBackground.labels.title,
					closeLabel: editorBackground.labels.close,
					icon: sidebarIcon,
				},
				createElement(
					'div',
					{
						className: 'sketchpad-post-editor-background-settings',
						style: { padding: '24px 16px' },
					},
					createElement(
						'div',
						{
							style: {
								alignItems: 'center',
								aspectRatio: '1.7',
								backgroundColor: enabled && 'transparent' !== color ? color : '#f6f7f7',
								backgroundImage: enabled && 'transparent' === color
									? 'linear-gradient(45deg, #e6e6e6 25%, transparent 25%, transparent 75%, #e6e6e6 75%), linear-gradient(45deg, #e6e6e6 25%, #fff 25%, #fff 75%, #e6e6e6 75%)'
									: 'none',
								backgroundPosition: '0 0, 8px 8px',
								backgroundSize: '16px 16px',
								border: '1px solid #dcdcde',
								borderRadius: '4px',
								display: 'flex',
								justifyContent: 'center',
								marginBottom: '24px',
								maxHeight: '240px',
							},
						},
						createElement(
							'div',
							{
								style: {
									alignItems: 'center',
									display: 'flex',
									gap: '32px',
								},
							},
							createElement(
								'span',
								{
									style: {
										color: getPreviewTextColor( enabled && 'transparent' !== color ? color : '#f6f7f7' ),
										fontSize: '84px',
										lineHeight: 1,
									},
								},
								'Aa'
							),
							createElement(
								'div',
								{
									style: {
										display: 'flex',
										flexDirection: 'column',
										gap: '16px',
									},
								},
								[ '#483613', '#f4eddf' ].map( ( swatchColor ) => createElement( 'span', {
									key: swatchColor,
									style: {
										backgroundColor: swatchColor,
										borderRadius: '50%',
										height: '40px',
										width: '40px',
									},
								} ) )
							)
						)
					),
					notice && createElement(
						'div',
						{
							style: {
								marginBottom: '16px',
							},
						},
						createElement(
							Notice,
							{
								status: notice.status,
								isDismissible: true,
								onRemove: () => setNotice( null ),
							},
							notice.message
						)
					),
					createElement( ToggleControl, {
						label: editorBackground.labels.enable,
						checked: enabled,
						onChange: setEnabled,
					} ),
					createElement(
						'p',
						{
							style: {
								color: '#646970',
								fontSize: '12px',
								margin: '8px 0 24px',
							},
						},
						editorBackground.labels.description
					),
					enabled && createElement(
						'div',
						{
							style: {
								alignItems: 'center',
								borderTop: '1px solid #dcdcde',
								display: 'flex',
								justifyContent: 'space-between',
								padding: '20px 0',
							},
						},
						createElement(
							'span',
							{ style: { flex: '1 1 50%', minWidth: 0 } },
							editorBackground.labels.color
						),
						createElement(
							'div',
							{ style: { flex: '1 1 50%', maxWidth: '50%', minWidth: 0, position: 'relative' } },
							createElement(
								Button,
								{
									variant: 'secondary',
									'aria-label': editorBackground.labels.color,
									'aria-expanded': isColorPickerOpen,
									onClick: () => setIsColorPickerOpen( ! isColorPickerOpen ),
									style: {
										alignItems: 'center',
										display: 'flex',
										whiteSpace: 'nowrap',
										width: '100%',
									},
								},
								createElement( 'span', {
									style: {
										backgroundColor: 'transparent' === color ? '#fff' : color,
										backgroundImage: 'transparent' === color
											? 'linear-gradient(45deg, #aaa 25%, transparent 25%, transparent 75%, #aaa 75%), linear-gradient(45deg, #aaa 25%, #fff 25%, #fff 75%, #aaa 75%)'
											: 'none',
										backgroundPosition: '0 0, 4px 4px',
										backgroundSize: '8px 8px',
										border: '1px solid #dcdcde',
										borderRadius: '50%',
										display: 'inline-block',
										flex: '0 0 20px',
										height: '20px',
										marginRight: '8px',
										verticalAlign: 'middle',
										width: '20px',
									},
								} ),
								createElement(
									'span',
									{
										style: {
											flex: '1 1 auto',
											minWidth: 0,
											overflow: 'hidden',
											textOverflow: 'ellipsis',
											whiteSpace: 'nowrap',
										},
									},
									getColorName( palettes, color )
								)
							),
							isColorPickerOpen && createElement(
								Popover,
								{
									placement: 'bottom-start',
									onClose: () => setIsColorPickerOpen( false ),
								},
								createElement(
									'div',
									{
										style: {
											boxSizing: 'border-box',
											maxWidth: 'calc(100vw - 32px)',
											padding: '16px',
											width: '420px',
										},
									},
									createElement( ColorPalette, {
										'aria-label': editorBackground.labels.color,
										colors: palettes,
										value: color,
										clearable: false,
										disableCustomColors: true,
										onChange: ( selectedColor ) => {
											if ( selectedColor ) {
												setColor( selectedColor );
												setIsColorPickerOpen( false );
											}
										},
									} )
								)
							)
						)
					),
					! isColorPickerOpen && createElement(
						Button,
						{
							variant: 'primary',
							onClick: saveSettings,
							disabled: saving,
							style: {
								justifyContent: 'center',
								marginTop: enabled ? '0' : '16px',
								width: '100%',
							},
						},
						saving ? settings.labels.saving : settings.labels.save
					)
				)
			)
		);
	}

	registerPlugin( 'sketchpad-post-editor-background-settings', {
		icon: sidebarIcon,
		render: PostEditorBackgroundSettings,
	} );
} )( window.wp, window.sketchpadSiteSettings );
