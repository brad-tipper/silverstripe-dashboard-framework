<div class="cms-content flexbox-area-grow fill-height $BaseCSSClasses" data-layout-type="border" data-pjax-fragment="Content">
	<div class="toolbar toolbar--north cms-content-header vertical-align-items">
		<div class="cms-content-header-info flexbox-area-grow vertical-align-items">
			<% include SilverStripe\\Admin\\CMSBreadcrumbs %>
		</div>
	</div>

	<div class="panel panel--padded panel--scrollable flexbox-area-grow">
		<% if $DashboardCards.Count %>
			<div class="bt-dashboard">
				<% loop $DashboardCards %>
					$Html
				<% end_loop %>
			</div>
		<% else %>
			<p class="bt-dashboard__empty">No cards yet. Add them under <code>DashboardAdmin.cards</code> in your config.</p>
		<% end_if %>
	</div>
</div>
