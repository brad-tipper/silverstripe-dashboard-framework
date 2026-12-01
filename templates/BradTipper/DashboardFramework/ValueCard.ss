<section class="bt-card bt-card--value bt-card--w{$Width}">
	<h3 class="bt-card__title">$Title</h3>
	<p class="bt-card__value">$Value</p>
	<% if $Description %><p class="bt-card__description">$Description</p><% end_if %>
	<% if $Rows.Count %>
		<% include BradTipper\\DashboardFramework\\CardRows Rows=$Rows %>
	<% end_if %>
</section>
