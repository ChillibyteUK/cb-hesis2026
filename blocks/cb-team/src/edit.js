import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl, TextareaControl } from '@wordpress/components';
import RepeaterField from '../../_shared/RepeaterField';
import EditorBlockShell from '../../_shared/EditorBlockShell';

const membersFields = [
	{ name: 'photo', label: __( 'Photo', 'cb-hesis2026' ), type: 'image' },
	{ name: 'name', label: __( 'Name', 'cb-hesis2026' ), type: 'text' },
	{ name: 'role', label: __( 'Role', 'cb-hesis2026' ), type: 'text' },
	{ name: 'bio', label: __( 'Bio', 'cb-hesis2026' ), type: 'textarea' },
	{ name: 'linkedinUrl', label: __( 'LinkedIn URL', 'cb-hesis2026' ), type: 'text' },
];

const membersEmptyRow = { photo: 0, name: '', role: '', bio: '', linkedinUrl: '' };

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { kicker, heading, intro, members } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-hesis2026-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } classPrefix="cb-hesis2026" textDomain="cb-hesis2026" title="CB Team">
			<div style={ { display: 'flex', flexWrap: 'wrap', gap: '12px' } }>
				<div style={ { flex: '50 1 0%' } }>
			<TextControl
				label={ __( 'Kicker', 'cb-hesis2026' ) }
				value={ kicker }
				onChange={ ( value ) => setAttributes( { kicker: value } ) }
			/>
				</div>
				<div style={ { flex: '50 1 0%' } }>
			<TextControl
				label={ __( 'Heading', 'cb-hesis2026' ) }
				value={ heading }
				onChange={ ( value ) => setAttributes( { heading: value } ) }
			/>
				</div>
			</div>
			<TextareaControl
				label={ __( 'Intro', 'cb-hesis2026' ) }
				value={ intro }
				onChange={ ( value ) => setAttributes( { intro: value } ) }
			/>
			<RepeaterField
				label={ __( 'Members', 'cb-hesis2026' ) }
				value={ members }
				onChange={ ( value ) => setAttributes( { members: value } ) }
				fields={ membersFields }
				emptyRow={ membersEmptyRow }
				layout="column"
			/>
		</EditorBlockShell>
	);
}
