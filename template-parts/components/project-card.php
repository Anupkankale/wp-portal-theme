<div class="project-card">
    <div class="card-header">
        <h3><?php the_title(); ?></h3>
        <span class="status-badge <?php echo esc_attr( get_post_meta( get_the_ID(), 'project_status', true ) ); ?>">
            <?php echo esc_html( get_post_meta( get_the_ID(), 'project_status', true ) ?: 'In Progress' ); ?>
        </span>
    </div>
    <div class="card-body">
        <p><?php the_excerpt(); ?></p>
        <div class="project-meta">
            <span>Deadline: <?php echo esc_html( get_post_meta( get_the_ID(), 'deadline', true ) ?: 'TBD' ); ?></span>
        </div>
    </div>
    <div class="card-footer">
        <a href="<?php the_permalink(); ?>" class="btn btn-secondary">View Details</a>
    </div>
</div>
