<section class="track-timeline-panel">
    <div class="track-panel-heading">
        <div>
            <h2>Your Order Journey</h2>
            <p>We'll keep you updated as your order progresses.</p>
        </div>
        <span class="live-indicator">
            <span></span> Tracking
        </span>
    </div>

    <div class="vertical-timeline">
        @foreach($trackingSteps as $index => $step)
            <div class="timeline-step {{ $step['state'] }}">
                <div class="timeline-marker-column">
                    <div class="timeline-marker">
                        <i class="bi {{ $step['icon'] }}"></i>
                    </div>

                    @if(!$loop->last)
                        <div class="timeline-connector"></div>
                    @endif
                </div>

                <div class="timeline-content">
                    <div class="timeline-title-row">
                        <h3>{{ $step['title'] }}</h3>

                        @if($step['state'] === 'completed')
                            <span class="timeline-state completed-label">
                                <i class="bi bi-check-circle-fill"></i> Completed
                            </span>
                        @elseif($step['state'] === 'current')
                            <span class="timeline-state current-label">
                                In Progress
                            </span>
                        @else
                            <span class="timeline-state upcoming-label">
                                Upcoming
                            </span>
                        @endif
                    </div>

                    <p>{{ $step['description'] }}</p>

                    @if($step['date'])
                        <span class="timeline-date">
                            <i class="bi bi-calendar3"></i>
                            {{ $step['date'] }} · {{ $step['time'] }}
                        </span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="timeline-note">
        <i class="bi bi-info-circle"></i>
        Order status updates will appear here as the bakery processes your order.
    </div>
</section>
