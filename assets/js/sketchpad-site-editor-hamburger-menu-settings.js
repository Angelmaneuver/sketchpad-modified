( function ( wp, settings ) {
	const { registerPlugin } = wp.plugins;
	const { PluginSidebar, PluginSidebarMoreMenuItem } = wp.editor;
	const { Button, ColorPalette, Notice, Popover, TextControl, ToggleControl } = wp.components;
	const { createElement, Fragment, useState } = wp.element;
	const { apiFetch } = wp;
	const sidebarIcon = createElement(
		'svg',
		{
			'aria-hidden': true,
			fill: 'currentColor',
			height: 24,
			viewBox: settings.hamburgerMenu.icon.viewBox,
			width: 24,
		},
		settings.hamburgerMenu.icon.paths.map( ( path, index ) => createElement( 'path', { key: index, d: path } ) )
	);

	function getColorName( palettes, color ) {
		for ( const palette of palettes ) {
			const selectedColor = palette.colors.find( ( preset ) => preset.color.toLowerCase() === color.toLowerCase() );
			if ( selectedColor ) {
				return selectedColor.name;
			}
		}

		return color;
	}

	function ColorPresetControl( { label, color, onChange, palettes } ) {
		const [ isOpen, setIsOpen ] = useState( false );

		return createElement(
			'div',
			{
				style: {
					alignItems: 'center',
					display: 'flex',
					gap: '12px',
					justifyContent: 'space-between',
					padding: '8px 0',
				},
			},
			createElement( 'span', { style: { flex: '1 1 50%', fontSize: '14px', minWidth: 0 } }, label ),
			createElement(
				'div',
				{ style: { flex: '1 1 50%', maxWidth: '50%', minWidth: 0, position: 'relative' } },
				createElement(
					Button,
					{
						variant: 'secondary',
						'aria-label': label,
						'aria-expanded': isOpen,
						onClick: () => setIsOpen( ! isOpen ),
						style: {
							border: '2px solid #3858e9',
							color: '#3858e9',
							display: 'flex',
							alignItems: 'center',
							fontWeight: 600,
							minHeight: '48px',
							padding: '8px 12px',
							whiteSpace: 'nowrap',
							textAlign: 'left',
							width: '100%',
						},
					},
					createElement( 'span', {
						style: {
							backgroundColor: color,
							border: '1px solid #dcdcde',
							borderRadius: '50%',
							display: 'inline-block',
							flex: '0 0 24px',
							height: '24px',
							marginRight: '10px',
							verticalAlign: 'middle',
							width: '24px',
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
				isOpen && createElement(
					Popover,
					{ placement: 'bottom-start', onClose: () => setIsOpen( false ) },
					createElement(
						'div',
						{ style: { boxSizing: 'border-box', maxWidth: 'calc(100vw - 32px)', padding: '16px', width: '420px' } },
						createElement( ColorPalette, {
							'aria-label': label,
							colors: palettes,
							value: color,
							clearable: false,
							disableCustomColors: true,
							onChange: ( selectedColor ) => {
								if ( selectedColor ) {
									onChange( selectedColor );
									setIsOpen( false );
								}
							},
						} )
					)
				)
			)
		);
	}

	function HamburgerMenuSettings() {
		const { hamburgerMenu } = settings;
		const [ themePalette, defaultPalette ] = wp.blockEditor.useSettings(
			'color.palette.theme',
			'color.palette.default'
		);
		const [ enabled, setEnabled ] = useState( hamburgerMenu.enabled );
		const [ openMark, setOpenMark ] = useState( hamburgerMenu.openMark );
		const [ closeMark, setCloseMark ] = useState( hamburgerMenu.closeMark );
		const [ backgroundColor, setBackgroundColor ] = useState( hamburgerMenu.backgroundColor );
		const [ hoverBackgroundColor, setHoverBackgroundColor ] = useState( hamburgerMenu.hoverBackgroundColor );
		const [ borderColor, setBorderColor ] = useState( hamburgerMenu.borderColor );
		const [ saving, setSaving ] = useState( false );
		const [ notice, setNotice ] = useState( null );

		function getButtonPalettes( currentColor ) {
			const palettes = [
				{
					name: settings.labels.theme,
					colors: ( themePalette || [] ).filter( ( preset ) => 'transparent' !== preset.color.toLowerCase() ),
				},
			];

			if ( defaultPalette && defaultPalette.length ) {
				palettes.push( {
					name: settings.labels.default,
					colors: defaultPalette.filter( ( preset ) => 'transparent' !== preset.color.toLowerCase() ),
				} );
			}

			const includesColor = palettes.some( ( palette ) => palette.colors.some(
				( preset ) => preset.color.toLowerCase() === currentColor.toLowerCase()
			) );
			if ( ! includesColor ) {
				palettes[ 0 ].colors = palettes[ 0 ].colors.concat( {
					name: currentColor,
					slug: `sketchpad-current-${ currentColor.replace( '#', '' ) }`,
					color: currentColor,
				} );
			}

			return palettes;
		}

		function saveSettings() {
			setSaving( true );
			setNotice( null );

			apiFetch( {
				path: hamburgerMenu.path,
				method: 'POST',
				data: { enabled, openMark, closeMark, backgroundColor, hoverBackgroundColor, borderColor },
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
				{ target: 'sketchpad-hamburger-menu-settings', icon: sidebarIcon },
				hamburgerMenu.labels.title
			),
			createElement(
				PluginSidebar,
				{
					name: 'sketchpad-hamburger-menu-settings',
					title: hamburgerMenu.labels.title,
					closeLabel: hamburgerMenu.labels.close,
					icon: sidebarIcon,
				},
				createElement(
					'div',
					{ className: 'sketchpad-hamburger-menu-settings', style: { padding: '24px 16px' } },
					notice && createElement(
						'div',
						{ style: { marginBottom: '16px' } },
						createElement(
							Notice,
							{ status: notice.status, isDismissible: true, onRemove: () => setNotice( null ) },
							notice.message
						)
					),
					createElement( ToggleControl, {
						label: hamburgerMenu.labels.enable,
						checked: enabled,
						onChange: setEnabled,
						style: { marginBottom: 0 },
					} ),
					createElement(
						'p',
						{
							style: {
								color: '#646970',
								fontSize: '12px',
								lineHeight: 1.5,
								margin: '8px 0 24px',
							},
						},
						hamburgerMenu.labels.description
					),
					createElement(
						'div',
						{ style: { borderTop: '1px solid #dcdcde', borderBottom: '1px solid #dcdcde', padding: '20px 0' } },
						createElement( TextControl, {
							label: hamburgerMenu.labels.openMark,
							value: openMark,
							onChange: setOpenMark,
							style: { marginBottom: '24px' }
						} ),
						createElement( TextControl, {
							label: hamburgerMenu.labels.closeMark,
							value: closeMark,
							onChange: setCloseMark,
						} ),
					),
					createElement( ColorPresetControl, {
						label: hamburgerMenu.labels.backgroundColor,
						color: backgroundColor,
						onChange: setBackgroundColor,
						palettes: getButtonPalettes( backgroundColor ),
					} ),
					createElement( ColorPresetControl, {
						label: hamburgerMenu.labels.hoverBackgroundColor,
						color: hoverBackgroundColor,
						onChange: setHoverBackgroundColor,
						palettes: getButtonPalettes( hoverBackgroundColor ),
					} ),
					createElement( ColorPresetControl, {
						label: hamburgerMenu.labels.borderColor,
						color: borderColor,
						onChange: setBorderColor,
						palettes: getButtonPalettes( borderColor ),
					} ),
					createElement(
						Button,
						{
							variant: 'primary',
							onClick: saveSettings,
							disabled: saving,
							style: {
								justifyContent: 'center',
								marginTop: '4px',
								minHeight: '48px',
								width: '100%',
							},
						},
						saving ? settings.labels.saving : settings.labels.save
					)
				)
			)
		);
	}

	registerPlugin( 'sketchpad-hamburger-menu-settings', {
		icon: sidebarIcon,
		render: HamburgerMenuSettings,
	} );
} )( window.wp, window.sketchpadSiteSettings );
