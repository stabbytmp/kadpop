<article class="kadpop-unit-plan">
    <h1>$Title</h1>
    <div class="typography">$Content</div>

    <% if $UnitPlan %>
        <h2>$UnitPlan.Title</h2>
        <div>$UnitPlan.Overview</div>

        <% if $UnitPlan.LessonPlans %>
            <h3>lesson sequence</h3>
            <ol>
                <% loop $UnitPlan.LessonPlans %>
                    <li><a href="$Top.Link('lesson')/$ID">$Title</a></li>
                <% end_loop %>
            </ol>
        <% end_if %>

        <% include kadpop_relationships Object=$UnitPlan %>
    <% end_if %>
</article>
