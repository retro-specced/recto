/* Entry number: a field in the post sidebar, and a live preview of numbers in the editor. No build step. */
( function ( wp ) {
	const { createElement: el } = wp.element;
	const { __ } = wp.i18n;
	const { useSelect } = wp.data;
	const { useEntityProp } = wp.coreData;

	if ( wp.blocks.registerBlockBindingsSource ) {
		wp.blocks.registerBlockBindingsSource( {
			name: 'gc/entry-number',
			label: __( 'Entry number', 'recto' ),
			usesContext: [ 'postId', 'postType' ],
			getValues( { select, context, bindings } ) {
				const post = context.postId && select( 'core' ).getEditedEntityRecord( 'postType', context.postType || 'post', context.postId );
				const number = ( post && post.meta && post.meta.gc_number ) || '000';
				const values = {};
				for ( const [ attribute, binding ] of Object.entries( bindings ) ) {
					values[ attribute ] = ( ( binding.args && binding.args.prefix ) || '' ) + number;
				}
				return values;
			},
		} );
	}

	function Panel() {
		const [ meta, setMeta ] = useEntityProp( 'postType', 'post', 'meta' );
		if ( ! meta ) {
			return null;
		}
		return el(
			wp.editor.PluginDocumentSettingPanel,
			{ name: 'gc-entry-number', title: __( 'Entry number', 'recto' ) },
			el( wp.components.TextControl, {
				label: __( 'Number in this section', 'recto' ),
				help: __( 'Set for you the first time you publish. Change it only if you need to.', 'recto' ),
				value: meta.gc_number || '',
				inputMode: 'numeric',
				onChange: ( value ) => setMeta( { ...meta, gc_number: value.replace( /\D/g, '' ) } ),
			} )
		);
	}

	wp.plugins.registerPlugin( 'gc-entry-number', {
		render() {
			const type = useSelect( ( select ) => select( 'core/editor' )?.getCurrentPostType?.(), [] );
			return type === 'post' ? el( Panel ) : null;
		},
	} );
} )( window.wp );
